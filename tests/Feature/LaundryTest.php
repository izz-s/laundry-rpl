<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User,Pelanggan,Layanan,Pesanan};
class LaundryTest extends TestCase {
    use RefreshDatabase;
    public function test_login_and_role(): void {
        $this->seed();
        $this->post('/login',['username'=>'petugas','password'=>'salah'])->assertSessionHasErrors();
        $this->post('/login',['username'=>'petugas','password'=>'Laundry123!'])->assertRedirect('/');
        $this->get('/laporan')->assertForbidden();
        $this->get('/layanan/create')->assertForbidden();
        $this->get('/')->assertOk();
    }
    public function test_order_payment_and_status_workflow(): void {
        $this->seed(); $this->actingAs(User::where('role','petugas')->first());
        $this->post('/pelanggan',['nama_pelanggan'=>'Budi','no_telepon'=>'08123456','alamat'=>'Depok'])->assertRedirect();
        $c=Pelanggan::first(); $l=Layanan::where('nama_layanan','Cuci setrika')->first();
        $data=['id_pelanggan'=>$c->id_pelanggan,'items'=>[['id_layanan'=>$l->id_layanan,'jumlah'=>2.5]]];
        $this->post('/pesanan',$data)->assertSessionHasNoErrors();
        $p=Pesanan::firstOrFail(); $url='/pesanan/'.$p->id_pesanan;
        $this->assertEquals(17500,$p->total_biaya);
        $this->assertCount(1,$p->riwayat);
        $this->patch($url.'/status',['status_pesanan'=>'Selesai'])->assertSessionHasErrors();
        foreach(['Diproses','Selesai','Siap Diambil'] as $s) $this->patch($url.'/status',['status_pesanan'=>$s])->assertSessionHasNoErrors();
        $this->patch($url.'/status',['status_pesanan'=>'Sudah Diambil'])->assertSessionHasErrors();
        $this->post($url.'/pembayaran',['metode_pembayaran'=>'Tunai','jumlah_bayar'=>1000])->assertSessionHasErrors();
        $this->post($url.'/pembayaran',['metode_pembayaran'=>'Tunai','jumlah_bayar'=>17500])->assertSessionHasNoErrors();
        $this->post($url.'/pembayaran',['metode_pembayaran'=>'Tunai','jumlah_bayar'=>17500])->assertSessionHasErrors();
        $this->patch($url.'/status',['status_pesanan'=>'Sudah Diambil'])->assertSessionHasNoErrors();
        $this->assertEquals('Sudah Diambil',$p->fresh()->status_pesanan);
        $this->assertCount(5,$p->fresh()->riwayat);
        $this->get($url.'/nota')->assertOk();
        $this->actingAs(User::where('role','pemilik')->first())->get('/laporan')->assertOk();
    }
}
