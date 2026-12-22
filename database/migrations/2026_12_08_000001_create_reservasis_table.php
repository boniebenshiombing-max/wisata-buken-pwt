<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->string('nama_tamu');
            $table->string('no_hp')->nullable();
            $table->string('jenis')->default('homestay');
            $table->string('nama_layanan')->default('Pondok Anggrek');
            $table->date('tanggal_reservasi');
            $table->date('tanggal_checkout')->nullable();
            $table->unsignedInteger('jumlah_tamu')->default(1);
            $table->unsignedInteger('harga_per_malam')->default(0);
            $table->unsignedInteger('total_harga')->default(0);
            $table->string('status')->default('Dikonfirmasi');
            $table->string('avatar_path')->default('images/avatar-male.png');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
