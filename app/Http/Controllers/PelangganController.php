<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class PelangganController extends Controller {
    public function index(Request $r){
        $data=Pelanggan::withCount('pesanan')->when($r->filled('q'),fn($q)=>$q->where(fn($w)=>$w->where('nama_pelanggan','like','%'.$r->q.'%')->orWhere('no_telepon','like','%'.$r->q.'%')))->latest('id_pelanggan')->paginate(15)->withQueryString();
        return view('pelanggan.index',compact('data'));
    }
    public function create(){ return view('pelanggan.form',['item'=>new Pelanggan]); }
    public function store(Request $r){ Pelanggan::create($this->data($r)); return redirect()->route('pelanggan.index')->with('success','Pelanggan ditambahkan.'); }
    public function edit(Pelanggan $pelanggan){ return view('pelanggan.form',['item'=>$pelanggan]); }
    public function update(Request $r,Pelanggan $pelanggan){ $pelanggan->update($this->data($r)); return redirect()->route('pelanggan.index')->with('success','Pelanggan diperbarui.'); }
    private function data(Request $r){ return $r->validate(['nama_pelanggan'=>'required|string|max:100','no_telepon'=>'required|string|max:25','alamat'=>'required|string|max:1000']); }
}
