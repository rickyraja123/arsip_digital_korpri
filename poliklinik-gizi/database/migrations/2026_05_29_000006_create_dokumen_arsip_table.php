<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_arsip', function (Blueprint $table) {
            $table->id();

            // Relasi polymorphic ke poli mana saja
            $table->string('arsipable_type'); // App\Models\PoliAnak, dll
            $table->unsignedBigInteger('arsipable_id');

            // Relasi ke pasien
            $table->foreignId('pasien_id')->nullable()
                  ->constrained('pasiens')->nullOnDelete();

            // Siapa yang upload
            $table->foreignId('uploaded_by')->nullable()
                  ->constrained('users')->nullOnDelete();

            // Info file
            $table->string('nama_dokumen');       // nama tampil
            $table->string('tipe_dokumen', 50);   // surat_rujukan, hasil_lab, rekam_medis, lainnya
            $table->string('file_path');           // path di storage
            $table->string('file_name');           // nama file asli
            $table->string('file_type', 10);       // pdf, jpg, png
            $table->unsignedBigInteger('file_size'); // bytes

            $table->text('keterangan')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['arsipable_type', 'arsipable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_arsip');
    }
};