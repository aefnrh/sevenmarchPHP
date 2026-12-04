<x-app-layout>
    <x-slot name="title">Reservasi - Seven March Pet Care</x-slot>

    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Reservasi</h1>
                <p class="text-gray-600 mb-8">Simpan permintaan kunjungan, lalu lanjutkan konfirmasi lewat WhatsApp. Tim toko akan menindaklanjuti pada jam praktik.</p>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <form action="{{ route('public.reservasi.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 8.988 9.246 9 6 9c-2.26 0-4.837-.49-6.32-1.275A12.45 12.45 0 013 9c0-3.42 1.486-6.39 3.756-8.387a13.25 13.25 0 012.494-2.143c2.588-.577 5.322-.577 7.91 0 1.118.373 2.124 1.058 2.949 1.873a13.1 13.1 0 011.168 3.048c.269.948.44 2.018.44 3.243 0 1.23-.17 2.47-.45 3.692-.234.52-.476 1.02-.726 1.493l.487.487a6 6 0 010 8.485l-.487-.487c-.25-.473-.492-.973-.726-1.493-.28-1.222-.45-2.462-.45-3.692 0-1.226.171-2.295.44-3.243a13.1 13.1 0 011.168-3.048c.825-.815 1.831-1.5 2.949-1.873 2.588-.577 5.322-.577 7.91 0a13.25 13.25 0 012.494 2.143c2.27 1.997 3.756 4.967 3.756 8.387a12.45 12.45 0 01-2.494 4.043c-.249.785-.496 1.57-.745 2.353a48.4 48.4 0 01-4.828-8.436c-.497-.551-1.01-1.042-1.523-1.494a12 12 0 01-1.523-1.494A12.45 12.45 0 0118 9c0-3.42-1.486-6.39-3.756-8.387a13.25 13.25 0 01-2.494-2.143c-2.588-.577-5.322-.577-7.91 0a13.25 13.25 0 01-2.494 2.143c-2.27 1.997-3.756 4.967-3.756 8.387a12.45 12.45 0 012.494 4.043c.249.783.496 1.568.745 2.348a48 48 0 004.828 8.436c.513.552 1.026 1.043 1.523 1.494a12 12 0 001.523 1.494A12.45 12.45 0 0118 9c0-3.42-1.486-6.39-3.756-8.387a13.25 13.25 0 01-2.494-2.143c-2.588-.577-5.322-.577-7.91 0a13.25 13.25 0 01-2.494 2.143c-2.27 1.997-3.756 4.967-3.756 8.387a12.45 12.45 0 012.494 4.043c.249.783.496 1.568.745 2.348l.487.487c.25.473.492.973.726 1.493.28 1.222.45 2.462.45 3.692 0 1.226-.171 2.295-.44 3.243a13.1 13.1 0 01-1.168 3.048c-.825.815-1.831 1.5-2.949 1.873-2.588.577-5.322.577-7.91 0a13.25 13.25 0 01-2.494-2.143c-2.27-1.997-3.756-4.967-3.756-8.387a12.45 12.45 0 012.494-4.043c-.249-.783-.496-1.568-.745-2.348a48.4 48.4 0 014.828-8.436c.497.551 1.01 1.042 1.523 1.494a12 12 0 001.523 1.494A12.45 12.45 0 016 9c0-3.42-1.486-6.39-3.756-8.387a13.25 13.25 0 012.494-2.143c2.588.577 5.322.577 7.91 0a13.25 13.25 0 012.494-2.143c2.27-1.997 3.756-4.967 3.756-8.387a12.45 12.45 0 01-2.494-4.043c-.249-.783-.496-1.568-.745-2.348z" />
                            </svg>
                            Identitas Pemilik
                        </h3>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="owner_name" required class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                                <input type="tel" name="owner_phone" required class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500" placeholder="0877xxxx">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                <input type="text" name="owner_address" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-4 mt-4">Informasi Hewan</h3>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hewan</label>
                                <input type="text" name="pet_name" required class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Hewan</label>
                                <select name="pet_species" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                                    <option value="anjing">Anjing</option>
                                    <option value="kucing">Kucing</option>
                                    <option value="burung">Burung</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ras / Breed</label>
                                <input type="text" name="pet_breed" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                <select name="pet_gender" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                                    <option value="jantan">Jantan</option>
                                    <option value="betina">Betina</option>
                                </select>
                            </div>
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-4 mt-4">Detail Reservasi</h3>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan</label>
                                <select name="service_id" required class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                                    <option value="">Pilih layanan</option>
                                    <option value="grooming">Pet Grooming</option>
                                    <option value="praktik_dokter">Praktik Dokter Hewan</option>
                                    <option value="usg">USG</option>
                                    <option value="scaling">Scaling</option>
                                    <option value="cek_darah">Cek Darah</option>
                                    <option value="pet_hotel">Pet Hotel</option>
                                    <option value="steril">Steril</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dokter yang Diinginkan</label>
                                <select name="doctor_id" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                                    <option value="">Biarkan kami yang menentukan</option>
                                    <option value="drh_susi">drh. Susi Susilawati</option>
                                    <option value="drh_adita">drh. Adita Novianti</option>
                                    <option value="drh_ayola">drh. Ayola Violenta</option>
                                    <option value="drh_agung">drh. Agung Feb</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kunjungan</label>
                                <input type="date" name="reservation_date" required class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Kunjungan</label>
                                <input type="time" name="reservation_time" required class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keluhan atau Alasan Pemeriksaan</label>
                            <textarea name="complaint" rows="4" class="w-full border border-gray-300 rounded-lg p-3 focus:border-green-500 focus:ring-green-500" placeholder="Ceritakan keluhan hewan peliharaan Anda..."></textarea>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <p class="text-sm text-blue-800">
                                <strong class="font-semibold">Penting:</strong> Reservasi ini merupakan permintaan reservasi, bukan otomatis reservasi yang sudah dikonfirmasi. Admin akan melakukan verifikasi dan konfirmasi reservasi terlebih dahulu melalui WhatsApp.
                            </p>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                            Buat Reservasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>