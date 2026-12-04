<x-admin-layout>
    <x-slot name="title">Laporan Pemeriksaan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Laporan Pemeriksaan</x-slot>
    <x-slot name="pageSubtitle">Laporan data rekam medis hewan</x-slot>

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
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700">Filter</button>
        </form>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Rekam Medis</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Hewan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Pemilik</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Dokter</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tanggal Pemeriksaan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Diagnosis</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($medicalRecords as $record)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $record->record_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $record->pet->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $record->pet->customer->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $record->doctor->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($record->examination_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700 max-w-[200px] truncate">{{ $record->diagnosis ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="{{ route('admin.medical-records.show', $record) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">Tidak ada data pemeriksaan.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $medicalRecords->links() }}
    </div>
</x-admin-layout>