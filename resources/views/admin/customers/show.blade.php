<x-admin-layout>
    <x-slot name="title">Detail Pelanggan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Detail Pelanggan</x-slot>
    <x-slot name="pageSubtitle">{{ $customer->name }}</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pelanggan</h3>
            <dl class="space-y-4">
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">No. Register</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $customer->register_number }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Nama Pemilik</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $customer->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Telepon</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $customer->phone }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Alamat</dt>
                    <dd class="text-sm text-gray-700">{{ $customer->address ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Tanggal Register</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($customer->registered_at)->format('d/m/Y') }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Hewan Peliharaan</h3>
            @if($customer->pets->count() > 0)
                <div class="space-y-3">
                    @foreach($customer->pets as $pet)
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $pet->name }}</h4>
                                    <p class="text-xs text-gray-500">{{ $pet->pet_number }} • {{ ucfirst($pet->species) }} • {{ ucfirst($pet->gender) }}</p>
                                    @if($pet->breed)
                                        <p class="text-xs text-gray-500">Ras: {{ $pet->breed }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('admin.pets.show', $pet) }}" class="text-sm text-green-600 hover:text-green-700 font-medium">Lihat Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 text-center py-4">Belum ada hewan terdaftar.</p>
            @endif
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-700 font-medium">Kembali</a>
    </div>
</x-admin-layout>