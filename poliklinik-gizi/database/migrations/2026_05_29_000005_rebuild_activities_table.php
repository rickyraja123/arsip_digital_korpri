<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel lama dan buat ulang yang lebih proper
        Schema::dropIfExists('activities');

        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // Siapa yang melakukan
            $table->foreignId('user_id')->nullable()
                  ->constrained('users')->nullOnDelete();

            // Jenis aksi: created, updated, deleted, restored, exported, uploaded
            $table->string('action', 50);

            // Model mana yang terdampak: Pasien, PoliAnak, PoliGigi, PoliKia
            $table->string('model_type', 100)->nullable();

            // ID record yang terdampak
            $table->unsignedBigInteger('model_id')->nullable();

            // Deskripsi aktivitas (human-readable)
            $table->text('description');

            // Nilai sebelum perubahan (JSON)
            $table->json('old_values')->nullable();

            // Nilai setelah perubahan (JSON)
            $table->json('new_values')->nullable();

            // IP address pengguna
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            // Index untuk pencarian cepat
            $table->index(['model_type', 'model_id']);
            $table->index('user_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('activity_name')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }
};