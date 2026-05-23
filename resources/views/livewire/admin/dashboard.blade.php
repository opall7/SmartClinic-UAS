<div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">Admin Dashboard</h2>
            <div class="text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 px-4 py-2 rounded-full shadow-sm">
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <!-- Card Pasien -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl shadow-blue-500/10 border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 opacity-20 group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Total Pasien</p>
                        <h3 class="text-4xl font-black text-gray-900 dark:text-white">{{ $total_pasien }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-500 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Data terupdate
                </div>
            </div>
            
            <!-- Card Dokter -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl shadow-emerald-500/10 border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 opacity-20 group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Total Dokter</p>
                        <h3 class="text-4xl font-black text-gray-900 dark:text-white">{{ $total_dokter }}</h3>
                    </div>
                    <div class="p-3 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-green-500 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Siap melayani
                </div>
            </div>
            
            <!-- Card Appointment -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl shadow-purple-500/10 border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 opacity-20 group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Total Appointment</p>
                        <h3 class="text-4xl font-black text-gray-900 dark:text-white">{{ $total_appointment }}</h3>
                    </div>
                    <div class="p-3 bg-purple-50 dark:bg-purple-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-purple-500 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Menunggu tindakan
                </div>
            </div>
            <!-- Card Rekam Medis -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl shadow-teal-500/10 border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 opacity-20 group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
                <div class="flex justify-between items-start relative z-10">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Total Rekam Medis</p>
                        <h3 class="text-4xl font-black text-gray-900 dark:text-white">{{ $total_rekam_medis }}</h3>
                    </div>
                    <div class="p-3 bg-teal-50 dark:bg-teal-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm text-teal-500 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Riwayat pasien
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 mt-8">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Tren Appointment (7 Hari Terakhir)</h3>
                <div class="relative h-64 w-full">
                    <canvas id="appointmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const ctx = document.getElementById('appointmentChart');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! $chart_labels !!},
                    datasets: [{
                        label: 'Jumlah Appointment',
                        data: {!! $appointments_data !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        pointBackgroundColor: '#2563eb',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: '#2563eb',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 24, 39, 0.8)',
                            padding: 12,
                            titleFont: { size: 14, family: 'Inter' },
                            bodyFont: { size: 14, family: 'Inter' },
                            cornerRadius: 8,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                color: '#6b7280',
                                font: { family: 'Inter' }
                            },
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false,
                            }
                        },
                        x: {
                            ticks: {
                                color: '#6b7280',
                                font: { family: 'Inter' }
                            },
                            grid: {
                                display: false,
                                drawBorder: false,
                            }
                        }
                    }
                }
            });
        });
    </script>
</div>
