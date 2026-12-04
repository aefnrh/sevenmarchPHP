<x-admin-layout>
    <x-slot name="title">Pengaturan - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Pengaturan Sistem</x-slot>
    <x-slot name="pageSubtitle">Konfigurasi sistem dan preferensi</x-slot>

    <div class="max-w-2xl bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Informasi Sistem</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg border border-gray-100">
                <span class="text-sm text-gray-600">Nama Aplikasi</span>
                <span class="text-sm font-medium text-gray-900">Seven March Pet Care</span>
            </div>
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg border border-gray-100">
                <span class="text-sm text-gray-600">Versi</span>
                <span class="text-sm font-medium text-gray-900">1.0.0</span>
            </div>
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg border border-gray-100">
                <span class="text-sm text-gray-600">Environment</span>
                <span class="text-sm font-medium text-gray-900">{{ config('app.env') }}</span>
            </div>
        </div>

        <h3 class="text-lg font-bold text-gray-900 mt-8 mb-4">Statistik Database</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-500 uppercase">Total Pelanggan</p>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Customer::count() }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-500 uppercase">Total Hewan</p>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Pet::count() }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-500 uppercase">Total Reservasi</p>
                <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Reservation::count() }}</p>
            </div>
        </div>
    </div>
</x-admin-layout>