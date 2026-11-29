<?php
namespace App\Http\Controllers;
use App\Models\{User,Pelanggan,Layanan,Pesanan,Pembayaran};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};

class UserController extends Controller {
    public function index(){ $data=User::orderBy('id_user')->paginate(15); return view('users.index',compact('data')); }
    public function create(){ return view('users.form',['item'=>new User]); }
    public function store(Request $r){ User::create($this->data($r)); return redirect()->route('users.index')->with('success','Pengguna ditambahkan.'); }
    public function edit(User $user){ return view('users.form',['item'=>$user]); }
    public function update(Request $r,User $user){
        $data=$this->data($r,$user); if(empty($data['password'])) unset($data['password']);
        if($user->id_user===$r->user()->id_user && $data['role']!=='pemilik') throw ValidationException::withMessages(['role'=>'Tidak dapat mengubah role akun sendiri.']);
        $user->update($data); return redirect()->route('users.index')->with('success','Pengguna diperbarui.');
    }
    private function data(Request $r,?User $u=null){ return $r->validate(['nama'=>'required|string|max:100','username'=>['required','alpha_dash','max:60',Rule::unique('users','username')->ignore($u?->id_user,'id_user')],'password'=>[$u?'nullable':'required','string','min:8','max:72'],'role'=>'required|in:pemilik,petugas']); }
}
