<?php

namespace App\Livewire\Pasien;

use Livewire\Component;
use App\Models\Dokter;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class Booking extends Component
{
    public $dokter_id;
    public $tanggal_booking;

    protected $rules = [
        'dokter_id' => 'required|exists:dokters,id',
        'tanggal_booking' => 'required|date|after_or_equal:today',
    ];

    public function render()
    {
        return view('livewire.pasien.booking', [
            'dokters' => Dokter::all()
        ])->layout('layouts.app');
    }

    public function store()
    {
        $this->validate();

        $user = Auth::user();
        if (!$user->pasien) {
            session()->flash('error', 'Silakan lengkapi data profil pasien Anda terlebih dahulu melalui admin.');
            return;
        }

        Appointment::create([
            'pasien_id' => $user->pasien->id,
            'dokter_id' => $this->dokter_id,
            'tanggal_booking' => $this->tanggal_booking,
            'status' => 'pending'
        ]);

        session()->flash('message', 'Booking Berhasil Dibuat. Silakan tunggu konfirmasi dari Admin.');
        $this->reset(['dokter_id', 'tanggal_booking']);
    }
}
