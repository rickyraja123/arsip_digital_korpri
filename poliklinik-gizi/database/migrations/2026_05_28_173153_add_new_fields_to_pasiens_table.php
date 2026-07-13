<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {

            $table->enum('status_pasien', [
                'BPJS',
                'Umum',
                'Asuransi'
            ])->after('jenis_kelamin');

            $table->string('dokter_penanggung_jawab')
                  ->after('status_pasien');

            $table->date('tanggal_kunjungan')
                  ->after('dokter_penanggung_jawab');

        });
    }

    public function down(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {

            $table->dropColumn([
                'status_pasien',
                'dokter_penanggung_jawab',
                'tanggal_kunjungan'
            ]);

        });
    }
};