<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class PesananController extends Controller {
    public function index(Request $r){ return $this->listing($r,'Transaksi Laundry'); }
    public function status(Request $r){ return $this->listing($r,'Status Laundry'); }
    private function listing(Request $r,$judul){
        $r->validate(['status'=>['nullable',Rule::in(Pesanan::STATUS)],'q'=>'nullable|string|max:100']);
        $data=Pesanan::with(['pelanggan','pembayaran'])->when($r->filled('q'),fn($q)=>$q->where(fn($w)=>$w->where('nomor_pesanan','like','%'.$r->q.'%')->orWhereHas('pelanggan',fn($p)=>$p->where('nama_pelanggan','like','%'.$r->q.'%'))))->when($r->filled('status'),fn($q)=>$q->where('status_pesanan',$r->status))->latest('id_pesanan')->paginate(15)->withQueryString();
        return view('pesanan.index',compact('data','judul'));
    }
    public function create(){ return view('pesanan.create',['pelanggan'=>Pelanggan::orderBy('nama_pelanggan')->get(),'layanan'=>Layanan::where('status','Aktif')->get()]); }
    public function store(Request $r){
        $data=$r->validate(['id_pelanggan'=>'required|exists:pelanggan,id_pelanggan','estimasi_selesai'=>'nullable|date|after:now','items'=>'required|array|min:1|max:20','items.*.id_layanan'=>'required|integer|distinct|exists:layanan,id_layanan','items.*.jumlah'=>'required|numeric|decimal:0,2|min:0.01|max:9999']);
        $pesanan=DB::transaction(function() use($data,$r){
            $total=0; $jam=0; $detail=[];
            foreach($data['items'] as $i){
                $l=Layanan::where('status','Aktif')->lockForUpdate()->find($i['id_layanan']);
                if(!$l) throw ValidationException::withMessages(['items'=>'Layanan tidak aktif.']);
                $jumlah=(float)$i['jumlah'];
                if($l->jenis_perhitungan==='satuan' && floor($jumlah)!==$jumlah) throw ValidationException::withMessages(['items'=>'Layanan satuan harus berupa bilangan bulat.']);
                $subtotal=round($jumlah*(float)$l->harga,2); $total+=$subtotal; $jam=max($jam,$l->estimasi_jam);
                $detail[]=['id_layanan'=>$l->id_layanan,'jumlah'=>$jumlah,'harga_satuan'=>$l->harga,'subtotal'=>$subtotal];
            }
            if($total>999999999999.99) throw ValidationException::withMessages(['items'=>'Total biaya melebihi batas.']);
            $p=Pesanan::create(['nomor_pesanan'=>'LD-'.now()->format('ymd').'-'.strtoupper(Str::random(8)),'id_pelanggan'=>$data['id_pelanggan'],'id_user'=>$r->user()->id_user,'tanggal_masuk'=>now(),'estimasi_selesai'=>$data['estimasi_selesai']??now()->addHours($jam),'total_biaya'=>$total,'status_pesanan'=>Pesanan::STATUS[0]]);
            $p->detail()->createMany($detail); $p->riwayat()->create(['id_user'=>$r->user()->id_user,'status_baru'=>Pesanan::STATUS[0],'waktu_perubahan'=>now(),'keterangan'=>'Pesanan diterima']); return $p;
        });
        return redirect()->route('pesanan.show',$pesanan)->with('success','Transaksi berhasil dibuat.');
    }
    public function show(Pesanan $pesanan){ $pesanan->load(['pelanggan','user','detail.layanan','riwayat.user','pembayaran']); return view('pesanan.show',['p'=>$pesanan]); }
    public function nota(Pesanan $pesanan){ $pesanan->load(['pelanggan','detail.layanan','pembayaran']); return view('pesanan.nota',['p'=>$pesanan]); }
    public function updateStatus(Request $r,Pesanan $pesanan){
        $data=$r->validate(['status_pesanan'=>['required',Rule::in(Pesanan::STATUS)],'keterangan'=>'nullable|string|max:500']);
        DB::transaction(function() use($r,$pesanan,$data){
            $p=Pesanan::lockForUpdate()->findOrFail($pesanan->id_pesanan); $old=$p->status_pesanan;
            $pos=array_search($old,Pesanan::STATUS,true); $next=Pesanan::STATUS[$pos+1]??null;
            if($data['status_pesanan']!==$next) throw ValidationException::withMessages(['status_pesanan'=>'Status harus mengikuti urutan pengerjaan.']);
            if($next==='Sudah Diambil' && !$p->lunas) throw ValidationException::withMessages(['status_pesanan'=>'Pembayaran harus lunas sebelum cucian diserahkan.']);
            $p->update(['status_pesanan'=>$next]); $p->riwayat()->create(['id_user'=>$r->user()->id_user,'status_sebelumnya'=>$old,'status_baru'=>$next,'waktu_perubahan'=>now(),'keterangan'=>$data['keterangan']??null]);
        }); return back()->with('success','Status pesanan diperbarui.');
    }
}
