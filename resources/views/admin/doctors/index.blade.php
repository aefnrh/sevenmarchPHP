<x-admin-layout>
    <x-slot name="title">Data Dokter - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Data Dokter</x-slot>
    <x-slot name="pageSubtitle">Kelola data dan akun dokter hewan</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.doctors.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Dokter
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nama</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Spesialisasi</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Email</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($doctors as $doctor)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $doctor->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $doctor->specialization ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $doctor->user->email }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $doctor->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $doctor->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="{{ route('admin.doctors.show', $doctor) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                            <a href="{{ route('admin.doctors.edit', $doctor) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data dokter.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $doctors->links() }}
    </div>
</x-admin-layout>