<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class DashboardController extends Controller {
    public function index(){
        $jumlah=Pesanan::selectRaw('status_pesanan, COUNT(*) as jumlah')->groupBy('status_pesanan')->pluck('jumlah','status_pesanan');
        $terbaru=Pesanan::with(['pelanggan','pembayaran'])->latest('id_pesanan')->limit(8)->get();
        return view('dashboard',compact('jumlah','terbaru'));
    }
}
