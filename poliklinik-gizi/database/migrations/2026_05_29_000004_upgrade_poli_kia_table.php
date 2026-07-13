<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poli_kia', function (Blueprint $table) {
            // Relasi ke pasien
            $table->foreignId('pasien_id')->nullable()->after('id')
                  ->constrained('pasiens')->nullOnDelete();

            // Nomor arsip otomatis
            $table->string('no_arsip', 30)->nullable()->unique()->after('pasien_id');

            // Resep obat
            $table->text('resep_obat')->nullable()->after('tindakan');

            // Status kunjungan
            $table->enum('status_kunjungan', [
                'menunggu', 'dalam_pemeriksaan', 'selesai', 'batal'
            ])->default('selesai')->after('resep_obat');
        });
        // Catatan: softDeletes sudah ada dari migration sebelumnya di poli_kia
    }

    public function down(): void
    {
        Schema::table('poli_kia', function (Blueprint $table) {
            $table->dropForeign(['pasien_id']);
            $table->dropColumn([
                'pasien_id', 'no_arsip', 'resep_obat', 'status_kunjungan'
            ]);
        });
    }
};