<x-app-layout>
    <x-slot name="title">Layanan - Seven March Pet Care</x-slot>

    <section class="py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Layanan Kami</h1>
            <p class="text-gray-600 mb-8">Semua layanan &amp; harga yang bisa dikerjakan di toko, dari perawatan rutin sampai tindakan medis.</p>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach([
                    ['Pet Grooming', 'Perawatan kecantikan dan kebersihan hewan peliharaan', 'Rp 150.000'],
                    ['Pet Shop', 'Belanja aksesori dan kebutuhan hewan peliharaan', 'Berbagi ragam'],
                    ['Praktik Dokter Hewan', 'Konsultasi dan pemeriksaan kesehatan hewan', 'Rp 200.000'],
                    ['USG', 'Ultrasound untuk diagnosa medis hewan', 'Rp 350.000'],
                    ['Scaling', 'Membersihkan karang gigi pada hewan peliharaan', 'Rp 250.000'],
                    ['Cek Darah', 'Pemeriksaan laboratorium darah hewan', 'Rp 300.000'],
                    ['Pet Hotel', 'Layanan rawat inap untuk hewan peliharaan', 'Rp 100.000/hari'],
                    ['Laboratorium', 'Pemeriksaan laboratorium lengkap untuk hewan', 'Rp 200.000'],
                    ['Steril', 'Pembedahan sterilisasi hewan peliharaan', 'Rp 750.000'],
                ] as $service)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $service[0] }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $service[1] }}</p>
                        <span class="font-semibold text-green-600">{{ $service[2] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>