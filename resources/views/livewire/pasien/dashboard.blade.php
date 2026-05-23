<div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Welcome Banner -->
        <div class="relative bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl overflow-hidden mb-8">
            <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>
            <div class="relative p-8 sm:p-10">
                <h2 class="text-3xl font-extrabold text-white mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-blue-100 text-lg max-w-2xl">Kami siap memberikan pelayanan kesehatan terbaik untuk Anda. Gunakan menu untuk membuat janji temu dengan dokter spesialis kami.</p>
                <div class="mt-6 flex gap-4">
                    <a href="{{ route('pasien.booking') }}" class="bg-white text-blue-700 hover:bg-blue-50 font-bold py-3 px-6 rounded-xl shadow-lg transition-all transform hover:-translate-y-1">Buat Janji Baru</a>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl shadow-gray-200/50 dark:shadow-none rounded-2xl border border-gray-100 dark:border-gray-700 p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Appointment Terbaru Anda
                </h3>
            </div>
            
            @if($appointments->count() > 0)
                <div class="space-y-4">
                    @foreach($appointments as $app)
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-lg">
                                    {{ substr($app->dokter->nama_dokter, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 dark:text-white">{{ $app->dokter->nama_dokter }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ \Carbon\Carbon::parse($app->tanggal_booking)->format('d F Y') }}
                                    </p>
                                </div>
                            </div>
                            <div>
                                @if($app->status == 'pending')
                                    <span class="inline-flex items-center bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full dark:bg-yellow-900/30 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800">
                                        <span class="w-2 h-2 me-1 bg-yellow-500 rounded-full"></span> Pending
                                    </span>
                                @elseif($app->status == 'approved')
                                    <span class="inline-flex items-center bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-800">
                                        <span class="w-2 h-2 me-1 bg-blue-500 rounded-full"></span> Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800">
                                        <span class="w-2 h-2 me-1 bg-green-500 rounded-full"></span> Done
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Tidak ada janji temu</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Anda belum pernah membuat appointment.</p>
                    <div class="mt-6">
                        <a href="{{ route('pasien.booking') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Buat Appointment Sekarang
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
