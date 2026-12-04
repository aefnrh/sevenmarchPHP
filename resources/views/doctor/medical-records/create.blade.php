<x-doctor-layout>
    <x-slot name="title">Input Rekam Medis - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Input Rekam Medis</x-slot>
    <x-slot name="pageSubtitle">{{ $reservation->pet->name }} - {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d/m/Y') }}</x-slot>

    <div class="max-w-3xl bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('doctor.medical-records.store', $reservation) }}" method="POST" class="space-y-6">
            @csrf @method('POST')

            <div class="p-4 bg-blue-50 rounded-xl border border-blue-100 mb-4">
                <h4 class="font-bold text-blue-900 mb-2">Informasi Reservasi</h4>
                <div class="grid md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-blue-700 font-medium">{{ $reservation->pet->name }}</p>
                        <p class="text-blue-600 text-xs">Hewan</p>
                    </div>
                    <div>
                        <p class="text-blue-700 font-medium">{{ $reservation->customer->name }}</p>
                        <p class="text-blue-600 text-xs">Pemilik</p>
                    </div>
                    <div>
                        <p class="text-blue-700 font-medium">{{ $reservation->service->name }}</p>
                        <p class="text-blue-600 text-xs">Layanan</p>
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Berat Badan (kg)</label>
                    <input type="number" step="0.1" name="weight" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Suhu Tubuh (°C)</label>
                    <input type="number" step="0.1" name="body_temperature" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keluhan</label>
                <textarea name="complaint" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">{{ old('complaint') ?? $reservation->complaint }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Pemeriksaan</label>
                <textarea name="examination_result" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnosis</label>
                <textarea name="diagnosis" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tindakan Medis</label>
                <textarea name="medical_action" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Obat / Resep</label>
                <textarea name="prescription" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Dokter</label>
                <textarea name="doctor_notes" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Kontrol Berikutnya</label>
                <input type="date" name="next_control_date" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <div class="flex justify-end pt-4">
                <a href="{{ route('doctor.patients.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-700 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors ml-2">Simpan Rekam Medis</button>
            </div>
        </form>
    </div>
</x-doctor-layout>