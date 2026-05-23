<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Appointment;

class Dashboard extends Component
{
    public function render()
    {
        // Generate chart data for the last 7 days
        $chart_labels = collect(range(6, 0))->map(function($days) {
            return now()->subDays($days)->format('M d');
        })->toArray();

        // Get appointments count per day for the last 7 days
        $appointments_data = collect(range(6, 0))->map(function($days) {
            $date = now()->subDays($days)->format('Y-m-d');
            return Appointment::whereDate('tanggal_booking', $date)->count();
        })->toArray();

        return view('livewire.admin.dashboard', [
            'total_pasien' => Pasien::count(),
            'total_dokter' => Dokter::count(),
            'total_appointment' => Appointment::count(),
            'total_rekam_medis' => \App\Models\RekamMedis::count(),
            'chart_labels' => json_encode($chart_labels),
            'appointments_data' => json_encode($appointments_data),
        ])->layout('layouts.app');
    }
}
