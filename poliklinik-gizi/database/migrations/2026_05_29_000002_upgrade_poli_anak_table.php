<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poli_anak', function (Blueprint $table) {
            // Relasi ke pasien
            $table->foreignId('pasien_id')->nullable()->after('id')
                  ->constrained('pasiens')->nullOnDelete();

            // Nomor arsip otomatis per poli
            $table->string('no_arsip', 30)->nullable()->unique()->after('pasien_id');

            // Kolom medis yang belum ada
            $table->text('diagnosa')->nullable()->after('keluhan_penyakit');
            $table->text('tindakan')->nullable()->after('diagnosa');
            $table->text('resep_obat')->nullable()->after('tindakan');

            // Status kunjungan
            $table->enum('status_kunjungan', [
                'menunggu', 'dalam_pemeriksaan', 'selesai', 'batal'
            ])->default('selesai')->after('resep_obat');

            // Soft delete
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('poli_anak', function (Blueprint $table) {
            $table->dropForeign(['pasien_id']);
            $table->dropColumn([
                'pasien_id', 'no_arsip', 'diagnosa',
                'tindakan', 'resep_obat', 'status_kunjungan'
            ]);
            $table->dropSoftDeletes();
        });
    }
};