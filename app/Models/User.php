<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;
    protected $fillable = ['nama','username','password','role'];
    protected $hidden = ['password'];
    protected $casts = ['password'=>'hashed'];
    public function pesanan(){ return $this->hasMany(Pesanan::class,'id_user'); }
}
