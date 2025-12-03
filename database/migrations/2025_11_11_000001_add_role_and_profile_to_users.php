<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->after('password');
            $table->string('nim', 20)->nullable()->after('role');
            $table->string('judul_kerja_praktek', 500)->nullable()->after('nim');
            $table->string('signature_path')->nullable()->after('judul_kerja_praktek');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nim', 'judul_kerja_praktek', 'signature_path']);
        });
    }
};

