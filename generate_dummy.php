<?php

use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Appointment;
use App\Models\RekamMedis;
use Faker\Factory as Faker;
use Carbon\Carbon;

$faker = Faker::create('id_ID');

echo "Generating Doctors...\n";
$dokters = [];
$spesialisList = ['Umum', 'Gigi', 'Anak', 'Penyakit Dalam', 'Kandungan', 'Mata', 'THT', 'Kulit dan Kelamin', 'Saraf', 'Tulang'];
for ($i = 0; $i < 10; $i++) {
    $dokters[] = Dokter::create([
        'nama_dokter' => $faker->title . ' ' . $faker->name,
        'spesialis' => $faker->randomElement($spesialisList),
        'jadwal_praktik' => $faker->randomElement(['Senin - Jumat', 'Selasa - Sabtu', 'Senin, Rabu, Jumat', 'Selasa, Kamis']) . ' (' . rand(8,12) . ':00 - ' . rand(13,18) . ':00)'
    ]);
}

echo "Generating Patients...\n";
$pasiens = [];
for ($i = 0; $i < 30; $i++) {
    $user = User::create([
        'name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'password' => bcrypt('password'),
        'role' => 'pasien'
    ]);

    $pasiens[] = Pasien::create([
        'user_id' => $user->id,
        'umur' => $faker->numberBetween(10, 70),
        'alamat' => $faker->address,
        'nomor_hp' => $faker->phoneNumber,
        'jenis_kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan'])
    ]);
}

echo "Generating Appointments...\n";
$statuses = ['pending', 'approved', 'done'];
for ($i = 0; $i < 60; $i++) {
    $pasien = $faker->randomElement($pasiens);
    $dokter = $faker->randomElement($dokters);
    
    // Generate dates around the current week (from 7 days ago to 7 days in the future)
    $tanggal = Carbon::now()->addDays(rand(-7, 7))->format('Y-m-d');
    
    // If the date is in the past, status is likely 'done'
    $status = $tanggal < date('Y-m-d') ? 'done' : $faker->randomElement(['pending', 'approved', 'done']);

    $appointment = Appointment::create([
        'pasien_id' => $pasien->id,
        'dokter_id' => $dokter->id,
        'tanggal_booking' => $tanggal,
        'status' => $status
    ]);

    // Generate Rekam Medis for 'done' appointments
    if ($status === 'done' && rand(0, 1) === 1) {
        RekamMedis::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'keluhan' => $faker->sentence(6),
            'diagnosa' => $faker->word() . ' ' . $faker->word(),
            'obat' => $faker->word() . ' ' . rand(1, 3) . 'x sehari',
            'tanggal_pemeriksaan' => $tanggal
        ]);
    }
}

echo "Dummy data generation complete!\n";
