<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\JadwalSetting;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name'     => 'Super Admin',
            'username' => 'superadmin',
            'email'    => 'admin@sekolah.sch.id',
            'role'     => 'super_admin',
            'password' => Hash::make('password123'),
        ]);

        $guru1 = User::create([
            'name'     => 'Guru BK Satu',
            'username' => 'gurubk1',
            'email'    => 'gurubk1@sekolah.sch.id',
            'role'     => 'guru',
            'password' => Hash::make('password123'),
        ]);

        // Buat jadwal setting default untuk guru 1
        JadwalSetting::create([
            'guru_id'          => $guru1->id,
            'jam_buka'         => '07:00:00',
            'jam_tutup'        => '14:30:00',
            'durasi_slot_menit'=> 30,
            'hari_aktif'       => json_encode(['Senin','Selasa','Rabu','Kamis','Jumat']),
        ]);

        $guru2 = User::create([
            'name'     => 'Guru BK Dua',
            'username' => 'gurubk2',
            'email'    => 'gurubk2@sekolah.sch.id',
            'role'     => 'guru',
            'password' => Hash::make('password123'),
        ]);

        JadwalSetting::create([
            'guru_id'          => $guru2->id,
            'jam_buka'         => '07:00:00',
            'jam_tutup'        => '14:30:00',
            'durasi_slot_menit'=> 30,
            'hari_aktif'       => json_encode(['Senin','Selasa','Rabu','Kamis','Jumat']),
        ]);
        
    }
}