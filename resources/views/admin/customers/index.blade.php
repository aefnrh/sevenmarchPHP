<x-admin-layout>
    <x-slot name="title">Data Pelanggan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Data Pelanggan</x-slot>
    <x-slot name="pageSubtitle">Kelola data pelanggan dan hewan peliharaan</x-slot>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-end gap-4">
        <div>
            <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Pelanggan
            </a>
        </div>
        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, telepon, register, atau nama hewan..." class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-gray-800 text-white rounded-lg font-medium hover:bg-gray-700 transition-colors">
                Cari
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">No. Register</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nama Pemilik</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Telepon</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Jumlah Hewan</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Tanggal Register</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($customers as $customer)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $customer->register_number }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->phone }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $customer->pets_count }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($customer->registered_at)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Lihat</a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">Edit</a>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini? Data hewan terkait juga akan terhapus.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i data-lucide="users" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="text-sm">Belum ada data pelanggan.</p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $customers->links() }}
    </div>
</x-admin-layout>