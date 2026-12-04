<x-admin-layout>
    <x-slot name="title">Edit Pelanggan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Edit Pelanggan</x-slot>
    <x-slot name="pageSubtitle">Mengubah data: {{ $customer->name }}</x-slot>

    <div class="max-w-2xl bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Register <span class="text-red-500">*</span></label>
                    <input type="text" name="register_number" required value="{{ old('register_number', $customer->register_number) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name', $customer->name) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon/WhatsApp <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" required value="{{ old('phone', $customer->phone) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Register <span class="text-red-500">*</span></label>
                    <input type="date" name="registered_at" required value="{{ old('registered_at', \Carbon\Carbon::parse($customer->registered_at)->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">{{ old('address', $customer->address) }}</textarea>
            </div>

            <div class="flex justify-end pt-4">
                <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-700 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors ml-2">Simpan</button>
            </div>
        </form>
    </div>
</x-admin-layout>