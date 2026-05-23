<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Appointment;
use Livewire\WithPagination;

class AppointmentIndex extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $appointments = Appointment::with(['pasien.user', 'dokter'])
            ->whereHas('pasien.user', function($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhereHas('dokter', function($q) {
                $q->where('nama_dokter', 'like', '%' . $this->search . '%');
            })
            ->latest('tanggal_booking')
            ->paginate(10);

        return view('livewire.admin.appointment-index', [
            'appointments' => $appointments
        ])->layout('layouts.app');
    }

    public function changeStatus($id, $status)
    {
        $appointment = Appointment::find($id);
        if ($appointment) {
            $appointment->status = $status;
            $appointment->save();
            session()->flash('message', 'Status Appointment Berhasil Diubah.');
        }
    }
}
