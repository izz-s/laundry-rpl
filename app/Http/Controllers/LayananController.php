<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class LayananController extends Controller {
    public function index(){ $data=Layanan::orderBy('id_layanan')->paginate(15); return view('layanan.index',compact('data')); }
    public function create(){ return view('layanan.form',['item'=>new Layanan]); }
    public function store(Request $r){ Layanan::create($this->data($r)); return redirect()->route('layanan.index')->with('success','Layanan ditambahkan.'); }
    public function edit(Layanan $layanan){ return view('layanan.form',['item'=>$layanan]); }
    public function update(Request $r,Layanan $layanan){
        $data=$this->data($r);
        if($layanan->detail()->exists() && $data['jenis_perhitungan']!==$layanan->jenis_perhitungan) throw ValidationException::withMessages(['jenis_perhitungan'=>'Satuan layanan yang sudah digunakan tidak dapat diubah. Buat layanan baru.']);
        $layanan->update($data); return redirect()->route('layanan.index')->with('success','Layanan diperbarui.');
    }
    private function data(Request $r){ return $r->validate(['nama_layanan'=>'required|string|max:100','jenis_perhitungan'=>'required|in:kg,satuan','harga'=>'required|numeric|decimal:0,2|min:1|max:99999999','estimasi_jam'=>'required|integer|min:1|max:720','status'=>'required|in:Aktif,Nonaktif']); }
}
