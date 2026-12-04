<x-doctor-layout>
    <x-slot name="title">Profil - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Profil Dokter</x-slot>
    <x-slot name="pageSubtitle">Informasi profil dan akun</x-slot>

    <div class="max-w-lg bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="text-center mb-6">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                <i data-lucide="user-md" class="w-10 h-10"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900">{{ $doctor->name }}</h3>
            <p class="text-sm text-gray-500">drh. {{ $doctor->specialization ?? 'Umum' }}</p>
        </div>

        <form action="{{ route('doctor.profile.update') }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required value="{{ old('name', $doctor->name) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required value="{{ old('email', auth()->user()->email) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                <input type="tel" name="phone" value="{{ old('phone', $doctor->phone) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor STR/SIM</label>
                <input type="text" name="license_number" value="{{ old('license_number', $doctor->license_number) }}" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-doctor-layout>