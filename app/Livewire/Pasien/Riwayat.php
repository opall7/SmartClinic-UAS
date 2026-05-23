<?php

namespace App\Livewire\Pasien;

use Livewire\Component;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;

class Riwayat extends Component
{
    public function render()
    {
        $user = Auth::user();
        $pasien = $user->pasien;
        
        $rekam_medis = $pasien ? RekamMedis::with('dokter')->where('pasien_id', $pasien->id)->latest('tanggal_pemeriksaan')->get() : collect();

        return view('livewire.pasien.riwayat', [
            'rekam_medis' => $rekam_medis
        ])->layout('layouts.app');
    }
}
