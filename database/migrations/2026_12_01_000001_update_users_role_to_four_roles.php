<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Perluas enum sementara agar nilai lama ('pimpinan') dan nilai baru dapat coexist
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pppk', 'pimpinan', 'kepala_bidang', 'kepala_dinas') NOT NULL DEFAULT 'pppk'");

        // 2. Migrasikan akun 'pimpinan' yang sudah ada menjadi 'kepala_dinas'
        DB::table('users')
            ->where('role', 'pimpinan')
            ->update(['role' => 'kepala_dinas']);

        // 3. Tetapkan tepat 4 peran target sesuai dokumen acuan
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pppk', 'kepala_bidang', 'kepala_dinas') NOT NULL DEFAULT 'pppk'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pppk', 'pimpinan', 'kepala_bidang', 'kepala_dinas') NOT NULL DEFAULT 'pppk'");

        DB::table('users')
            ->where('role', 'kepala_dinas')
            ->update(['role' => 'pimpinan']);

        DB::table('users')
            ->where('role', 'kepala_bidang')
            ->update(['role' => 'pppk']);

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'pppk', 'pimpinan') NOT NULL DEFAULT 'pppk'");
    }
};
