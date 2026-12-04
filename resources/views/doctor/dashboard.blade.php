<x-doctor-layout>
    <x-slot name="title">Dokter Dashboard - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Dashboard Dokter</x-slot>
    <x-slot name="pageSubtitle">Selamat datang kembali, dr. {{ auth()->user()->name }}</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Pasien Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['patients_today'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Menunggu Pemeriksaan</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['pending_examination'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center text-yellow-600">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Sedang Diperiksa</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['in_examination'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600">
                    <i data-lucide="stethoscope" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Selesai Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['completed_today'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Patients -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Pasien Hari Ini</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="pb-3 text-sm font-semibold text-gray-600">Waktu</th>
                        <th class="pb-3 text-sm font-semibold text-gray-600">Hewan</th>
                        <th class="pb-3 text-sm font-semibold text-gray-600">Pemilik</th>
                        <th class="pb-3 text-sm font-semibold text-gray-600">Layanan</th>
                        <th class="pb-3 text-sm font-semibold text-gray-600">Status</th>
                        <th class="pb-3 text-sm font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($todays_patients as $patient)
                        <tr>
                            <td class="py-3 text-sm text-gray-900 font-medium">{{ \Carbon\Carbon::parse($patient->reservation_time)->format('H:i') }}</td>
                            <td class="py-3 text-sm text-gray-700">{{ $patient->pet->name }}</td>
                            <td class="py-3 text-sm text-gray-700">{{ $patient->customer->name }}</td>
                            <td class="py-3 text-sm text-gray-700">{{ $patient->service->name }}</td>
                            <td class="py-3">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if($patient->status === 'menunggu_konfirmasi') bg-yellow-100 text-yellow-700
                                    @elseif($patient->status === 'dikonfirmasi') bg-blue-100 text-blue-700
                                    @elseif($patient->status === 'sedang_diperiksa') bg-purple-100 text-purple-700
                                    @elseif($patient->status === 'selesai') bg-green-100 text-green-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $patient->status)) }}
                                </span>
                            </td>
                            <td class="py-3 text-sm">
                                @if($patient->status !== 'selesai')
                                    <a href="#" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat Riwayat</a>
                                @else
                                    <span class="text-sm text-gray-500">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-500">Belum ada pasien hari ini.</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-blue-600">
                <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Input Rekam Medis</h4>
            <p class="text-sm text-gray-500 mb-4">Catat hasil pemeriksaan dan diagnosis</p>
            <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Mulai Pemeriksaan →</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-green-600">
                <i data-lucide="calendar" class="w-6 h-6"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Jadwal Praktik</h4>
            <p class="text-sm text-gray-500 mb-4">Lihat jadwal praktik Anda</p>
            <a href="{{ route('doctor.schedules.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">Lihat Jadwal →</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-purple-600">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">Daftar Pasien</h4>
            <p class="text-sm text-gray-500 mb-4">Kelola data pasien Anda</p>
            <a href="{{ route('doctor.patients.index') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">Lihat Pasien →</a>
        </div>
    </div>
</x-doctor-layout>