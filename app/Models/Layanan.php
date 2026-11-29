<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model {
    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';
    public $timestamps = false;
    protected $fillable = ['nama_layanan','jenis_perhitungan','harga','estimasi_jam','status'];
    public function detail(){ return $this->hasMany(DetailPesanan::class,'id_layanan'); }
}
