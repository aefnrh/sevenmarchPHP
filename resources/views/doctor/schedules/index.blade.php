<x-doctor-layout>
    <x-slot name="title">Jadwal Pemeriksaan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Jadwal Pemeriksaan</x-slot>
    <x-slot name="pageSubtitle">Jadwal praktik dan janji temu hari ini</x-slot>

    <div class="mb-6 flex gap-4">
        <div class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg font-medium">
            <i data-lucide="clock" class="w-4 h-4 mr-2"></i> Jadwal Praktik
        </div>
    </div>

    <!-- Jadwal Praktik Dokter -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Jadwal Praktik Mingguan</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Hari</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jam Mulai</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jam Selesai</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($schedules as $schedule)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($schedule->day_of_week) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $schedule->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $schedule->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada jadwal praktik.</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Janji Temu Hari Ini -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Janji Temu Hari Ini</h3>
        @if($appointments->count() > 0)
            <div class="space-y-3">
                @foreach($appointments as $appointment)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $appointment->pet->name }}</p>
                            <p class="text-xs text-gray-500">{{ $appointment->customer->name }} • {{ $appointment->service->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($appointment->reservation_time)->format('H:i') }}</p>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                Janji Temu
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500 text-center py-4">Belum ada janji temu hari ini.</p>
        @endif
    </div>
</x-doctor-layout>