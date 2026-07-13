<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            if (!Schema::hasColumn('pasiens', 'tanggal_lahir')) {
                $table->string('tanggal_lahir')->after('keluhan_penyakit');
            }
            if (!Schema::hasColumn('pasiens', 'umur')) {
                $table->integer('umur')->after('tanggal_lahir');
            }
            if (!Schema::hasColumn('pasiens', 'keluhan_penyakit')) {
                $table->text('keluhan_penyakit')->after('umur');
            }
            if (!Schema::hasColumn('pasiens', 'alamat')) {
                $table->string('alamat', 255)->after('keluhan_penyakit');
            }
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {

            $table->dropColumn([
                'tanggal_lahir',
                'umur',
                'keluhan_penyakit',
                'alamat'
            ]);

        });
    }
};
