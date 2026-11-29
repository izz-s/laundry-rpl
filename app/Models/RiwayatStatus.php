<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model {
    protected $table = 'riwayat_status';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;
    protected $fillable = ['id_pesanan','id_user','status_sebelumnya','status_baru','waktu_perubahan','keterangan'];
    protected $casts = ['waktu_perubahan'=>'datetime'];
    public function user(){ return $this->belongsTo(User::class,'id_user'); }
    public function pesanan(){ return $this->belongsTo(Pesanan::class,'id_pesanan'); }
}
