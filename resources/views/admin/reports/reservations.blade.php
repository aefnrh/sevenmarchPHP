<x-admin-layout>
    <x-slot name="title">Laporan Reservasi - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Laporan Reservasi</x-slot>
    <x-slot name="pageSubtitle">Laporan data reservasi pelanggan</x-slot>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form method="GET" class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 rounded-lg p-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 rounded-lg p-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="border border-gray-300 rounded-lg p-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700">Filter</button>
        </form>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Reservasi</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Pemilik</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Hewan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Layanan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Dokter</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tanggal</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Sumber</th>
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
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $reservation->service->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $reservation->doctor->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($reservation->source) }}</td>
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
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-6 py-12 text-center text-gray-500">Tidak ada data reservasi.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $reservations->links() }}
    </div>
</x-admin-layout>