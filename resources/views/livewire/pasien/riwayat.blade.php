<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-200">Riwayat Rekam Medis</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Tanggal Pemeriksaan</th>
                            <th class="px-6 py-3">Dokter</th>
                            <th class="px-6 py-3">Keluhan</th>
                            <th class="px-6 py-3">Diagnosa</th>
                            <th class="px-6 py-3">Obat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekam_medis as $rm)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4">{{ $rm->tanggal_pemeriksaan }}</td>
                                <td class="px-6 py-4">{{ $rm->dokter->nama_dokter }}</td>
                                <td class="px-6 py-4">{{ $rm->keluhan }}</td>
                                <td class="px-6 py-4">{{ $rm->diagnosa ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $rm->obat ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center">Belum ada riwayat rekam medis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
