<x-admin-layout>
    <x-slot name="title">Laporan Pelanggan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Laporan Pelanggan</x-slot>
    <x-slot name="pageSubtitle">Laporan data pelanggan terdaftar</x-slot>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form method="GET" class="flex flex-col md:flex-row gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 rounded-lg p-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 rounded-lg p-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700">Filter</button>
        </form>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Register</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nama Pemilik</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Telepon</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jumlah Hewan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jumlah Reservasi</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tanggal Register</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($customers as $customer)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $customer->register_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->pets_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->reservations_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($customer->registered_at)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada data pelanggan.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $customers->links() }}
    </div>
</x-admin-layout>