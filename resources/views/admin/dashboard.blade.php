<x-admin-layout>
    <x-slot name="title">Admin Dashboard - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Dashboard Admin</x-slot>
    <x-slot name="pageSubtitle">Selamat datang kembali, {{ auth()->user()->name }}</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Pelanggan</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_customers'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Hewan</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_pets'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                    <i data-lucide="paw" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Reservasi Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['reservations_today'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Menunggu Konfirmasi</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['pending_confirmation'] ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center text-yellow-600">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Reservations -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Reservasi Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="pb-3 text-sm font-semibold text-gray-600">No. Reservasi</th>
                            <th class="pb-3 text-sm font-semibold text-gray-600">Pemilik</th>
                            <th class="pb-3 text-sm font-semibold text-gray-600">Hewan</th>
                            <th class="pb-3 text-sm font-semibold text-gray-600">Tanggal</th>
                            <th class="pb-3 text-sm font-semibold text-gray-600">Status</th>
                            <th class="pb-3 text-sm font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recent_reservations as $reservation)
                            <tr>
                                <td class="py-3 text-sm text-gray-900 font-medium">{{ $reservation->reservation_number }}</td>
                                <td class="py-3 text-sm text-gray-700">{{ $reservation->customer->name }}</td>
                                <td class="py-3 text-sm text-gray-700">{{ $reservation->pet->name }}</td>
                                <td class="py-3 text-sm text-gray-700">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</td>
                                <td class="py-3">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                        @if($reservation->status === 'menunggu_konfirmasi') bg-yellow-100 text-yellow-700
                                        @elseif($reservation->status === 'dikonfirmasi') bg-blue-100 text-blue-700
                                        @elseif($reservation->status === 'selesai') bg-green-100 text-green-700
                                        @elseif($reservation->status === 'dibatalkan') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 text-sm">
                                    <a href="#" class="text-green-600 hover:text-green-700 text-sm font-medium">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-500">Belum ada reservasi.</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Today's Schedule -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Jadwal Pemeriksaan Hari Ini</h3>
            <div class="space-y-4">
                @foreach($todays_schedules as $schedule)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $schedule->pet->name }}</p>
                            <p class="text-xs text-gray-500">{{ $schedule->customer->name }} - {{ $schedule->service->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($schedule->reservation_time)->format('H:i') }}</p>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                Menunggu
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">Jadwal pemeriksaan kosong hari ini.</p>
                @endforeach
            </div>
        </div>
    </div>
</x-admin-layout>