<x-app-layout>
    <x-slot name="title">Kontak - Seven March Pet Care</x-slot>

    <section class="py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Kontak Kami</h1>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Kontak</h3>
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-start gap-3">
                            <span class="text-green-600">📍</span>
                            <span>Jl. Pramuka No. 101, Purwawinangun, Kecamatan Kuningan, Kabupaten Kuningan, Jawa Barat 45512, Indonesia</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-green-600">📞</span>
                            <span>WhatsApp: <a href="https://wa.me/6287784461160" class="text-green-600 hover:underline">0877 8446 1160</a></span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-green-600">📸</span>
                            <span>Instagram: <a href="#" class="text-green-600 hover:underline">@sevenmarch_petcare</a></span>
                        </li>
                    </ul>

                    <h3 class="text-lg font-bold text-gray-900 mt-8 mb-4">Jam Operasional</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li><span class="font-medium">Pet Grooming:</span> 07.00 - 17.00</li>
                        <li><span class="font-medium">Pet Shop:</span> 07.00 - 19.30</li>
                        <li><span class="font-medium">Praktik Dokter Hewan:</span> 09.00 - 19.30</li>
                        <li><span class="font-medium">Jam Besuk Rawat Inap:</span> 11.00 - 15.00</li>
                    </ul>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Kirim Pesan</h3>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Anda</label>
                            <input type="text" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                            <textarea rows="4" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500" required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700 transition-colors">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>