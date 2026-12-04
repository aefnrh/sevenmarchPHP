<x-admin-layout>
    <x-slot name="title">Tambah Hewan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Tambah Hewan</x-slot>
    <x-slot name="pageSubtitle">Registrasi hewan peliharaan baru</x-slot>

    <div class="max-w-lg bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('admin.pets.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pemilik <span class="text-red-500">*</span></label>
                <select name="customer_id" required class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    <option value="">Pilih pemilik</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Identitas <span class="text-red-500">*</span></label>
                    <input type="text" name="pet_number" required value="{{ old('pet_number') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hewan <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Hewan <span class="text-red-500">*</span></label>
                    <select name="species" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                        <option value="anjing">Anjing</option>
                        <option value="kucing">Kucing</option>
                        <option value="burung">Burung</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="gender" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                        <option value="jantan">Jantan</option>
                        <option value="betina">Betina</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ras / Breed</label>
                    <input type="text" name="breed" value="{{ old('breed') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Register <span class="text-red-500">*</span></label>
                <input type="date" name="registered_at" required value="{{ old('registered_at') ?? now()->format('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>

            <div class="flex justify-end pt-4">
                <a href="{{ route('admin.pets.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-700 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors ml-2">Simpan</button>
            </div>
        </form>
    </div>
</x-admin-layout>