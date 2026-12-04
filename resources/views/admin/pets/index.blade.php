<x-admin-layout>
    <x-slot name="title">Data Hewan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Data Hewan</x-slot>
    <x-slot name="pageSubtitle">Kelola data hewan peliharaan</x-slot>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-end gap-4">
        <a href="{{ route('admin.pets.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Hewan
        </a>
        <form action="{{ route('admin.pets.index') }}" method="GET" class="flex gap-3 w-full md:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama hewan, pemilik, atau nomor identitas..." class="w-full pl-4 pr-10 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white rounded-lg font-medium hover:bg-gray-700">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Identitas</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nama Hewan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Pemilik</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jenis/Kelamin</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pets as $pet)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $pet->pet_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $pet->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $pet->customer->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($pet->species) }} / {{ ucfirst($pet->gender) }}</td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="{{ route('admin.pets.show', $pet) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                            <a href="{{ route('admin.pets.edit', $pet) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data hewan.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $pets->links() }}
    </div>
</x-admin-layout>