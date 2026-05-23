<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        \App\Models\User::create([
            'name' => 'Admin SmartClinic',
            'email' => 'admin@smartclinic.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // 2. Create Pasien Users
        $pasienUser1 = \App\Models\User::create([
            'name' => 'Budi Tabuti',
            'email' => 'budi@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'pasien'
        ]);

        $pasienUser2 = \App\Models\User::create([
            'name' => 'Siti Aisyah',
            'email' => 'siti@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'pasien'
        ]);

        // 3. Create Pasien Profiles
        $pasien1 = \App\Models\Pasien::create([
            'user_id' => $pasienUser1->id,
            'umur' => 28,
            'alamat' => 'Jl. Merdeka No. 10, Jakarta',
            'nomor_hp' => '081234567890',
            'jenis_kelamin' => 'Laki-laki'
        ]);

        $pasien2 = \App\Models\Pasien::create([
            'user_id' => $pasienUser2->id,
            'umur' => 24,
            'alamat' => 'Jl. Sudirman No. 5, Bandung',
            'nomor_hp' => '089876543210',
            'jenis_kelamin' => 'Perempuan'
        ]);

        // 4. Create Dokters
        $dokter1 = \App\Models\Dokter::create([
            'nama_dokter' => 'Dr. Andi Pratama',
            'spesialis' => 'Umum',
            'jadwal_praktik' => 'Senin - Jumat (08:00 - 15:00)'
        ]);

        $dokter2 = \App\Models\Dokter::create([
            'nama_dokter' => 'Dr. Ratna Sari',
            'spesialis' => 'Penyakit Dalam',
            'jadwal_praktik' => 'Selasa, Kamis, Sabtu (09:00 - 13:00)'
        ]);

        $dokter3 = \App\Models\Dokter::create([
            'nama_dokter' => 'Dr. Bima Sakti',
            'spesialis' => 'Gigi',
            'jadwal_praktik' => 'Senin, Rabu, Jumat (10:00 - 16:00)'
        ]);

        // 5. Create Appointments
        \App\Models\Appointment::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_booking' => now()->addDays(2)->format('Y-m-d'),
            'status' => 'pending'
        ]);

        \App\Models\Appointment::create([
            'pasien_id' => $pasien2->id,
            'dokter_id' => $dokter2->id,
            'tanggal_booking' => now()->subDays(1)->format('Y-m-d'),
            'status' => 'done'
        ]);

        // 6. Create Rekam Medis
        \App\Models\RekamMedis::create([
            'pasien_id' => $pasien2->id,
            'dokter_id' => $dokter2->id,
            'keluhan' => 'Sakit perut parah di bagian bawah',
            'diagnosa' => 'Gejala Usus Buntu',
            'obat' => 'Antibiotik, Painkiller',
            'tanggal_pemeriksaan' => now()->subDays(1)->format('Y-m-d')
        ]);
    }
}
