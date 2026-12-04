<x-doctor-layout>
    <x-slot name="title">Rekam Medis - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Rekam Medis Saya</x-slot>
    <x-slot name="pageSubtitle">Riwayat pemeriksaan yang telah Anda tangani</x-slot>

    <div class="mb-6 flex gap-3 w-full md:w-auto">
        <form action="{{ route('doctor.medical-records.index') }}" method="GET" class="flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor rekam atau nama hewan..." class="w-full pl-4 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Rekam Medis</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Hewan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Pemilik</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tanggal</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($medicalRecords as $record)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $record->record_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $record->pet->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $record->pet->customer->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($record->examination_date)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="{{ route('doctor.medical-records.show', $record) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada rekam medis.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $medicalRecords->links() }}
    </div>
</x-doctor-layout>