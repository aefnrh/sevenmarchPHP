<x-app-layout>
    <x-slot name="title">Dokter - Seven March Pet Care</x-slot>

    <section class="py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Tim Dokter Kami</h1>
            <p class="text-gray-600 mb-8">Yang praktik di Seven March Pet Care. Jadwal dan informasi dokter hewan.</p>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach([
                    ['drh. Susi Susilawati', 'SS', 'Praktik Dokter Hewan', 'Senin - Jumat: 09.00 - 19.30'],
                    ['drh. Adita Novianti', 'AN', 'Praktik Dokter Hewan', 'Senin - Sabtu: 09.00 - 19.30'],
                    ['drh. Ayola Violenta', 'AV', 'Praktik Dokter Hewan', 'Selasa - Minggu: 09.00 - 19.30'],
                    ['drh. Agung Feb', 'AF', 'Praktik Dokter Hewan', 'Senin - Kamis: 09.00 - 19.30'],
                    ['Hilman Maulana', 'HM', 'Pet Shop &amp; Grooming', 'Senin - Minggu: 07.00 - 19.30'],
                ] as $doctor)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-green-600 font-bold text-lg">{{ $doctor[1] }}</span>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-1">{{ $doctor[0] }}</h3>
                        <p class="text-sm text-green-600 font-medium mb-2">{{ $doctor[2] }}</p>
                        <p class="text-xs text-gray-500">{{ $doctor[3] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>