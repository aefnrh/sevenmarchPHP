<x-admin-layout>
    <x-slot name="title">Reservasi - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Manajemen Reservasi</x-slot>
    <x-slot name="pageSubtitle">Kelola semua reservasi dari website dan admin</x-slot>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-end gap-4">
        <div>
            <a href="{{ route('admin.reservations.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i> Reservasi Manual
            </a>
        </div>
        <form action="{{ route('admin.reservations.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor reservasi, nama pemilik, atau telepon..." class="w-full pl-4 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <select name="status" class="border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                <option value="">Semua Status</option>
                @foreach(['menunggu_konfirmasi', 'dikonfirmasi', 'dijadwalkan', 'sedang_diperiksa', 'selesai', 'dibatalkan'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white rounded-lg font-medium hover:bg-gray-700">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Reservasi</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Pemilik</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Hewan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tanggal</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($reservations as $reservation)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $reservation->reservation_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $reservation->customer->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $reservation->pet->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                @if($reservation->status === 'menunggu_konfirmasi') bg-yellow-100 text-yellow-700
                                @elseif($reservation->status === 'dikonfirmasi') bg-blue-100 text-blue-700
                                @elseif($reservation->status === 'selesai') bg-green-100 text-green-700
                                @elseif($reservation->status === 'dibatalkan') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="{{ route('admin.reservations.show', $reservation) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                            <form action="{{ route('admin.reservations.update-status', $reservation) }}" method="POST" class="inline" onsubmit="return confirm('Ubah status reservasi?')">
                                @csrf @method('PUT')
                                <select name="status" class="border border-gray-300 rounded px-2 py-1 text-sm focus:ring-green-500 focus:border-green-500 outline-none" onchange="this.form.submit()">
                                    @foreach(['menunggu_konfirmasi', 'dikonfirmasi', 'dijadwalkan', 'sedang_diperiksa', 'selesai', 'dibatalkan'] as $s)
                                        <option value="{{ $s }}" {{ $reservation->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Belum ada reservasi.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $reservations->links() }}
    </div>
</x-admin-layout>