<x-app-layout>
    <x-slot name="title">Konfirmasi Reservasi - Seven March Pet Care</x-slot>

    <section class="py-12">
        <div class="container mx-auto px-4 max-w-2xl">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center">
                <i data-lucide="check-circle" class="w-12 h-12 mx-auto text-green-500 mb-4"></i>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Reservasi Tersimpan</h2>
                <p class="text-lg text-gray-600 mb-6">Permintaan kunjungan Anda telah berhasil disimpan dalam sistem.</p>

                <div class="mb-6">
                    <p class="font-medium text-gray-700">No. Reservasi:</p>
                    <p class="text-2xl font-bold text-green-600">{{ $reservation->reservation_number }}</p>
                </div>

                <div class="space-y-4 text-left">
                    <p><strong>Nama Pemilik:</strong> {{ $reservation->customer->name }}</p>
                    <p><strong>Nomor Telepon:</strong> {{ $reservation->customer->phone }}</p>
                    <p><strong>Nama Hewan:</strong> {{ $reservation->pet->name }}</p>
                    <p><strong>Jenis Layanan:</strong> {{ $reservation->service->name }}</p>
                    @if($reservation->doctor)
                        <p><strong>Dokter:</strong> {{ $reservation->doctor->name }}</p>
                    @else
                        <p><strong>Dokter:</strong> Biarkan kami yang menentukan</p>
                    @endif
                    <p><strong>Tanggal Kunjungan:</strong> {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('l, d/m/Y') }}</p>
                    <p><strong>Waktu:</strong> {{ $reservation->reservation_time }}</p>
                    @if($reservation->complaint)
                        <p><strong>Keluhan:</strong> {{ $reservation->complaint }}</p>
                    @endif
                </div>

                <div class="mt-8 pt-8 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        <strong class="font-semibold">Penting:</strong> Reservasi ini merupakan permintaan reservasi, bukan otomatis reservasi yang sudah dikonfirmasi. Tim Seven March Pet Care akan melakukan verifikasi dan konfirmasi reservasi terlebih dahulu melalui WhatsApp.
                    </p>
                    <a href="{{ $waUrl }}" target="_blank" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition-colors">
                        <i data-lucide="whatsapp" class="w-5 h-5"></i> Konfirmasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        lucide.createIcons();
    </script>
</x-app-layout>