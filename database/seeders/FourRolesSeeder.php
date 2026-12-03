<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FourRolesSeeder extends Seeder
{
    /**
     * Seed 4 akun peran utama sesuai dokumen acuan sistem:
     * admin, pppk, kepala_bidang, dan kepala_dinas.
     */
    public function run(): void
    {
        // 1. Administrator
        User::updateOrCreate(
            ['email' => 'admin@subang.go.id'],
            [
                'name' => 'Administrator Disarpus',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Kepala Dinas (Read-Only Eksekutif)
        User::updateOrCreate(
            ['email' => 'kadis@subang.go.id'],
            [
                'name' => 'Drs. Iwan Rudianto, M.Si.',
                'password' => Hash::make('password'),
                'role' => 'kepala_dinas',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 3. Kepala Bidang (Verifikator & Monitor per Unit)
        $kabid = User::updateOrCreate(
            ['email' => 'kabid@subang.go.id'],
            [
                'name' => 'Drs. Dasman',
                'nip' => '196902041994021001',
                'password' => Hash::make('password'),
                'role' => 'kepala_bidang',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $unitDisarpus = Unit::where('kode', 'DISARPUS-SBG')->first() ?? Unit::first();
        if ($unitDisarpus && is_null($unitDisarpus->kepala_user_id)) {
            $unitDisarpus->update(['kepala_user_id' => $kabid->id]);
        }

        // 4. Pegawai PPPK Demo
        $pppkUser = User::updateOrCreate(
            ['email' => 'pppk@subang.go.id'],
            [
                'name' => 'Ahmad Hidayat, S.IP',
                'password' => Hash::make('password'),
                'role' => 'pppk',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($unitDisarpus) {
            Employee::updateOrCreate(
                ['user_id' => $pppkUser->id],
                [
                    'unit_id' => $unitDisarpus->id,
                    'nip' => '199008152023211001',
                    'nomor_pppk' => 'PPPK-2023-0012',
                    'nama' => 'Ahmad Hidayat, S.IP',
                    'jabatan' => 'Arsiparis Ahli Pertama',
                    'status' => true,
                ]
            );
        }
    }
}
