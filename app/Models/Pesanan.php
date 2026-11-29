<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model {
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;
    protected $fillable = ['nomor_pesanan','id_pelanggan','id_user','tanggal_masuk','estimasi_selesai','total_biaya','status_pesanan'];
    public const STATUS = ['Baru Diterima','Diproses','Selesai','Siap Diambil','Sudah Diambil'];
    protected $casts = ['tanggal_masuk'=>'datetime','estimasi_selesai'=>'datetime'];
    public function pelanggan(){ return $this->belongsTo(Pelanggan::class,'id_pelanggan'); }
    public function user(){ return $this->belongsTo(User::class,'id_user'); }
    public function detail(){ return $this->hasMany(DetailPesanan::class,'id_pesanan'); }
    public function riwayat(){ return $this->hasMany(RiwayatStatus::class,'id_pesanan')->orderBy('id_riwayat'); }
    public function pembayaran(){ return $this->hasOne(Pembayaran::class,'id_pesanan'); }
    public function getLunasAttribute(){ return $this->pembayaran && $this->pembayaran->status_pembayaran === 'Lunas' && (float)$this->pembayaran->jumlah_bayar >= (float)$this->total_biaya; }
}
