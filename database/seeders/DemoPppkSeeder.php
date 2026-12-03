<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoPppkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $unit = Unit::where('kode', 'DISARPUS-SBG')->first() ?? Unit::first();

        $user = User::updateOrCreate(
            ['email' => 'pppk@subang.go.id'],
            [
                'name' => 'Ahmad Hidayat, S.IP',
                'password' => Hash::make('password'),
                'role' => 'pppk',
                'email_verified_at' => now(),
            ]
        );

        Employee::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nip' => '199008152023211001',
                'unit_id' => $unit ? $unit->id : 1,
                'nomor_pppk' => 'PPPK-2023-0012',
                'nama' => 'Ahmad Hidayat, S.IP',
                'jabatan' => 'Arsiparis Ahli Pertama',
                'status' => true,
            ]
        );
    }
}
