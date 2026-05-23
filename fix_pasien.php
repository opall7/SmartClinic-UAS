<?php
foreach(App\Models\User::where('role', 'pasien')->get() as $u) {
    if(!$u->pasien) {
        App\Models\Pasien::create([
            'user_id' => $u->id,
            'nama' => $u->name,
            'umur' => 25,
            'alamat' => 'Alamat Default',
            'nomor_hp' => '08123456789',
            'jenis_kelamin' => 'Laki-laki'
        ]);
    }
}
echo "Done\n";
