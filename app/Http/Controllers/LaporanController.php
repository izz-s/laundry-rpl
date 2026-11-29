<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class LaporanController extends Controller {
    public function index(Request $r){
        $d=$r->validate(['mulai'=>'nullable|required_with:akhir|date_format:Y-m-d','akhir'=>'nullable|required_with:mulai|date_format:Y-m-d|after_or_equal:mulai']);
        $mulai=$d['mulai']??now()->startOfMonth()->toDateString(); $akhir=$d['akhir']??now()->toDateString();
        $q=Pesanan::whereBetween('tanggal_masuk',[$mulai.' 00:00:00',$akhir.' 23:59:59']);
        $jumlah=(clone $q)->count(); $belum=(clone $q)->where('status_pesanan','!=','Sudah Diambil')->count();
        $pendapatan=Pembayaran::where('status_pembayaran','Lunas')->whereBetween('tanggal_pembayaran',[$mulai.' 00:00:00',$akhir.' 23:59:59'])->sum('jumlah_bayar');
        $data=$q->with(['pelanggan','pembayaran'])->latest('tanggal_masuk')->paginate(25)->withQueryString(); return view('laporan.index',compact('mulai','akhir','jumlah','belum','pendapatan','data'));
    }
}
