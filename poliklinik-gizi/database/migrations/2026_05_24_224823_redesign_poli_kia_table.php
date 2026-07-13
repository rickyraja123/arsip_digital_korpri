<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poli_kia', function (Blueprint $table) {

            $table->dropForeign(['pasien_id']);

            $table->dropColumn([
                'no_antrian',
                'pasien_id',
                'jam_kunjungan',
                'status',
                'resep_obat',
                'biaya_tindakan',
                'biaya_obat',
                'total_biaya',
                'status_bayar',
                'catatan',
            ]);

            $table->string('nama_pasien')->after('id');

            $table->string('umur')
                  ->after('nama_pasien');

            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ])->after('umur');

            $table->text('alamat')
                  ->nullable()
                  ->after('tanggal_lahir');

            $table->string('dokter_penanggung_jawab')
                  ->nullable()
                  ->after('tindakan');
        });
    }

    public function down(): void
    {
        Schema::table('poli_kia', function (Blueprint $table) {

            $table->string('no_antrian')->nullable();

            $table->foreignId('pasien_id')
                  ->nullable()
                  ->constrained('pasiens');

            $table->time('jam_kunjungan')->nullable();

            $table->enum('status', [
                'menunggu',
                'dalam_pemeriksaan',
                'selesai',
                'batal'
            ])->default('menunggu');

            $table->text('resep_obat')->nullable();

            $table->decimal('biaya_tindakan', 10, 2)
                  ->default(0);

            $table->decimal('biaya_obat', 10, 2)
                  ->default(0);

            $table->decimal('total_biaya', 10, 2)
                  ->default(0);

            $table->enum('status_bayar', [
                'belum_bayar',
                'sudah_bayar'
            ])->default('belum_bayar');

            $table->text('catatan')->nullable();

            $table->dropColumn([
                'nama_pasien',
                'umur',
                'jenis_kelamin',
                'alamat',
                'dokter_penanggung_jawab',
            ]);
        });
    }
};