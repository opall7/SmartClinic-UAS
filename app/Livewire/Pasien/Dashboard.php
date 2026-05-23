<?php

namespace App\Livewire\Pasien;

use Livewire\Component;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $pasien = $user->pasien;
        
        $appointments = $pasien ? Appointment::where('pasien_id', $pasien->id)->latest('tanggal_booking')->take(5)->get() : collect();

        return view('livewire.pasien.dashboard', [
            'appointments' => $appointments
        ])->layout('layouts.app');
    }
}
