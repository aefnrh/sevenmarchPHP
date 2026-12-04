<x-admin-layout>
    <x-slot name="title">Jadwal Dokter - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Jadwal Dokter</x-slot>
    <x-slot name="pageSubtitle">Kelola jadwal praktik dokter</x-slot>

    <div class="mb-6 flex gap-4">
        <button class="px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
            <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Jadwal
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Dokter</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Hari</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jam Mulai</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jam Selesai</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($schedules as $schedule)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $schedule->doctor->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($schedule->day_of_week) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $schedule->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $schedule->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="#" class="text-green-600 hover:text-green-700 text-sm font-medium">Edit</a>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada jadwal dokter.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $schedules->links() }}
    </div>
</x-admin-layout>