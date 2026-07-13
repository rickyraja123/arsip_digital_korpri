<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('poli_anak', function (Blueprint $table) {
            $table->dropColumn('status_kunjungan');
            $table->string('dokter_penanggung_jawab')->after('no_hp');
            $table->date('tanggal_kunjungan')->after('dokter_penanggung_jawab');
        });
    }

    public function down(): void
    {
        Schema::table('poli_anak', function (Blueprint $table) {
            $table->dropColumn('dokter_penanggung_jawab');
            $table->dropColumn('tanggal_kunjungan');
            $table->string('status_kunjungan')->after('no_hp');
        });
    }
};