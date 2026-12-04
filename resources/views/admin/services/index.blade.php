<x-admin-layout>
    <x-slot name="title">Layanan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Manajemen Layanan</x-slot>
    <x-slot name="pageSubtitle">Kelola layanan dan harga</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Layanan
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nama Layanan</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Harga</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Durasi</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($services as $service)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $service->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $service->price ? 'Rp ' . number_format($service->price, 0, ',', '.') : '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $service->duration ? $service->duration . ' menit' : '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $service->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-right">
                            <a href="{{ route('admin.services.show', $service) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data layanan.</td></tr>
                @endforeach
            </tbody>
        </table>
        {{ $services->links() }}
    </div>
</x-admin-layout>