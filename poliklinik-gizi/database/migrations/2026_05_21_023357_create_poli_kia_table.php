<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poli_kia', function (Blueprint $table) {
            $table->id();
            $table->string('no_antrian')->nullable();
            $table->foreignId('pasien_id')->nullable()->constrained('pasiens');
            $table->date('tanggal_kunjungan')->nullable();
            $table->time('jam_kunjungan')->nullable();
            $table->enum('status', ['menunggu','dalam_pemeriksaan','selesai','batal'])->default('menunggu');
            $table->date('tanggal_lahir')->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->text('keluhan')->nullable();
            $table->text('diagnosa')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('resep_obat')->nullable();
            $table->decimal('biaya_tindakan', 10, 2)->default(0);
            $table->decimal('biaya_obat', 10, 2)->default(0);
            $table->decimal('total_biaya', 10, 2)->default(0);
            $table->enum('status_bayar', ['belum_bayar','sudah_bayar'])->default('belum_bayar');
            $table->text('catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poli_kia');
    }
};