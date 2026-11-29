<?php
namespace Database\Seeders;
use App\Models\{User,Layanan};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach (['pemilik'=>'Pemilik Usaha','petugas'=>'Petugas Laundry'] as $role=>$nama) {
            User::firstOrCreate(['username'=>$role],['nama'=>$nama,'password'=>'Laundry123!','role'=>$role]);
        }
        foreach ([['Cuci kering','kg',5000,24],['Cuci setrika','kg',7000,48],['Setrika saja','kg',4000,24],['Bed cover','satuan',25000,48]] as [$nama,$jenis,$harga,$jam]) {
            Layanan::firstOrCreate(['nama_layanan'=>$nama],['jenis_perhitungan'=>$jenis,'harga'=>$harga,'estimasi_jam'=>$jam,'status'=>'Aktif']);
        }
    }
}
