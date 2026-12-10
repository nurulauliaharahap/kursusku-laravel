<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel activity_logs.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tabel users
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Identitas pengguna
            $table->string('user_name')->nullable();
            $table->string('role')->nullable();

            // Informasi aktivitas
            $table->string('action');
            $table->string('module');

            // ID data yang mengalami perubahan
            $table->unsignedBigInteger('record_id')->nullable();

            // Keterangan aktivitas
            $table->text('description')->nullable();

            // Alamat IP pengguna
            $table->string('ip_address', 45)->nullable();

            // Waktu pencatatan
            $table->timestamps();

            // Index untuk membantu pencarian
            $table->index('created_at');
            $table->index('module');
            $table->index('action');
        });
    }

    /**
     * Menghapus tabel activity_logs.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};