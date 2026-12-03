<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom foto participant.
     */
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('phone');
        });
    }

    /**
     * Menghapus kolom foto participant.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};