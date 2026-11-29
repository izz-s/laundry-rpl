<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class PembayaranController extends Controller {
    public function index(Request $r){
        $data=Pesanan::with(['pelanggan','pembayaran'])->when($r->filled('q'),fn($q)=>$q->where(fn($w)=>$w->where('nomor_pesanan','like','%'.$r->q.'%')->orWhereHas('pelanggan',fn($p)=>$p->where('nama_pelanggan','like','%'.$r->q.'%'))))->latest('id_pesanan')->paginate(15)->withQueryString(); return view('pembayaran.index',compact('data'));
    }
    public function store(Request $r,Pesanan $pesanan){
        $data=$r->validate(['metode_pembayaran'=>'required|in:Tunai,Transfer,QRIS','jumlah_bayar'=>'required|numeric|decimal:0,2|min:0.01']);
        DB::transaction(function() use($pesanan,$data){
            $p=Pesanan::lockForUpdate()->findOrFail($pesanan->id_pesanan);
            if($p->pembayaran()->exists()) throw ValidationException::withMessages(['jumlah_bayar'=>'Pembayaran sudah tercatat.']);
            if(round((float)$data['jumlah_bayar']*100)!==round((float)$p->total_biaya*100)) throw ValidationException::withMessages(['jumlah_bayar'=>'Nominal harus sama dengan total tagihan.']);
            $p->pembayaran()->create($data+['tanggal_pembayaran'=>now(),'status_pembayaran'=>'Lunas']);
        }); return back()->with('success','Pembayaran berhasil dicatat.');
    }
}
