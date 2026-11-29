<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $t) {
            $t->increments('id_user'); $t->string('nama',100); $t->string('username',60)->unique();
            $t->string('password'); $t->enum('role',['pemilik','petugas']);
        });
        Schema::create('pelanggan', function (Blueprint $t) {
            $t->increments('id_pelanggan'); $t->string('nama_pelanggan',100); $t->string('no_telepon',25); $t->text('alamat');
        });
        Schema::create('layanan', function (Blueprint $t) {
            $t->increments('id_layanan'); $t->string('nama_layanan',100); $t->enum('jenis_perhitungan',['kg','satuan']);
            $t->decimal('harga',12,2); $t->unsignedInteger('estimasi_jam'); $t->enum('status',['Aktif','Nonaktif'])->default('Aktif');
        });
        Schema::create('pesanan', function (Blueprint $t) {
            $t->increments('id_pesanan'); $t->string('nomor_pesanan',40)->unique();
            $t->unsignedInteger('id_pelanggan'); $t->unsignedInteger('id_user');
            $t->dateTime('tanggal_masuk')->index(); $t->dateTime('estimasi_selesai'); $t->decimal('total_biaya',14,2);
            $t->enum('status_pesanan',['Baru Diterima','Diproses','Selesai','Siap Diambil','Sudah Diambil'])->default('Baru Diterima')->index();
            $t->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan'); $t->foreign('id_user')->references('id_user')->on('users');
        });
        Schema::create('detail_pesanan', function (Blueprint $t) {
            $t->increments('id_detail'); $t->unsignedInteger('id_pesanan'); $t->unsignedInteger('id_layanan');
            $t->decimal('jumlah',10,2); $t->decimal('harga_satuan',12,2); $t->decimal('subtotal',14,2);
            $t->foreign('id_pesanan')->references('id_pesanan')->on('pesanan'); $t->foreign('id_layanan')->references('id_layanan')->on('layanan');
        });
        Schema::create('riwayat_status', function (Blueprint $t) {
            $t->increments('id_riwayat'); $t->unsignedInteger('id_pesanan'); $t->unsignedInteger('id_user');
            $t->string('status_sebelumnya',30)->nullable(); $t->string('status_baru',30); $t->dateTime('waktu_perubahan'); $t->text('keterangan')->nullable();
            $t->foreign('id_pesanan')->references('id_pesanan')->on('pesanan'); $t->foreign('id_user')->references('id_user')->on('users');
        });
        Schema::create('pembayaran', function (Blueprint $t) {
            $t->increments('id_pembayaran'); $t->unsignedInteger('id_pesanan')->unique(); $t->dateTime('tanggal_pembayaran')->index();
            $t->string('metode_pembayaran',30); $t->decimal('jumlah_bayar',14,2); $t->enum('status_pembayaran',['Lunas','Belum Lunas']);
            $t->foreign('id_pesanan')->references('id_pesanan')->on('pesanan');
        });
    }
    public function down(): void {
        foreach (['pembayaran','riwayat_status','detail_pesanan','pesanan','layanan','pelanggan','users'] as $table) Schema::dropIfExists($table);
    }
};
