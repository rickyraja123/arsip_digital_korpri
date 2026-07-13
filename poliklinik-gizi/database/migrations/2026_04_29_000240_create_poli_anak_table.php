<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poli_anak', function (Blueprint $table) {
            $table->id();
            $table->string('nama_anak');
            $table->integer('umur');
            $table->string('jenis_kelamin');
            $table->text('alamat');
            $table->text('keluhan_penyakit');
            $table->date('tanggal_lahir');
            $table->string('no_hp');
            $table->string('status_kunjungan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poli_anak');
    }
};