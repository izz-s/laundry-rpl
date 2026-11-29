<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model {
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;
    protected $fillable = ['id_pesanan','id_layanan','jumlah','harga_satuan','subtotal'];
    public function pesanan(){ return $this->belongsTo(Pesanan::class,'id_pesanan'); }
    public function layanan(){ return $this->belongsTo(Layanan::class,'id_layanan'); }
}
