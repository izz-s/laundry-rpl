<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model {
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;
    protected $fillable = ['id_pesanan','tanggal_pembayaran','metode_pembayaran','jumlah_bayar','status_pembayaran'];
    protected $casts = ['tanggal_pembayaran'=>'datetime'];
    public function pesanan(){ return $this->belongsTo(Pesanan::class,'id_pesanan'); }
}
