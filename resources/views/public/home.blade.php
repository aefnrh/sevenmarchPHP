<x-app-layout>
    <x-slot name="title">Beranda - Seven March Pet Care</x-slot>

    <!-- Hero Section -->
    <section class="bg-green-600 text-white py-16 lg:py-24 overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 mb-4 bg-green-500/30 backdrop-blur-sm rounded-full text-xs font-semibold tracking-wider text-green-100 uppercase">
                    Pet Care &amp; Klinik Hewan
                </span>
                <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6">
                    Peduli Kesehatan Hewan<br>Peliharaan Anda
                </h1>
                <p class="text-lg lg:text-xl text-green-100 mb-8 max-w-lg leading-relaxed">
                    Pet shop, grooming, dan layanan kesehatan hewan di Kuningan.
                    Belanja aksesori, grooming sesuai ukuran, praktik dokter hewan,
                    dan rawat inap dalam satu toko.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('reservasi') }}" class="px-8 py-4 bg-white text-green-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                        Jadwalkan Kunjungan
                    </a>
                    <a href="{{ route('layanan') }}" class="px-8 py-4 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors">
                        Lihat Layanan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="bg-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 text-center">
                    <div class="text-green-600 text-4xl mb-3">🕒</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Jam Operasional</h3>
                    <p class="text-gray-600 text-sm">07.00 - 19.30 (WIB)<br>Buka setiap hari</p>
                </div>
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 text-center">
                    <div class="text-green-600 text-4xl mb-3">📍</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Lokasi</h3>
                    <p class="text-gray-600 text-sm">Jl. Pramuka No. 101,<br>Purwawinangun, Kuningan</p>
                </div>
                <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100 text-center">
                    <div class="text-green-600 text-4xl mb-3">💬</div>
                    <h3 class="font-semibold text-gray-900 mb-2">WhatsApp</h3>
                    <p class="text-gray-600 text-sm">0877 8446 1160<br>Chat langsung kami</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Siap untuk kunjungan?</h2>
                <p class="text-gray-600 mb-8">Simpan permintaan kunjungan, lalu lanjutkan konfirmasi lewat WhatsApp.</p>
                <a href="{{ route('reservasi') }}" class="px-8 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition-colors">
                    Buat Reservasi Sekarang
                </a>
            </div>
        </div>
    </section>
</x-app-layout>