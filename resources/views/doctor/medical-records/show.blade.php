<x-doctor-layout>
    <x-slot name="title">Detail Rekam Medis - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Detail Rekam Medis</x-slot>
    <x-slot name="pageSubtitle">{{ $medicalRecord->record_number }}</x-slot>

    <div class="max-w-3xl bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $medicalRecord->record_number }}</h3>
                <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($medicalRecord->examination_date)->format('d/m/Y') }} • dr. {{ $medicalRecord->doctor->name }}</p>
            </div>
            <a href="{{ route('doctor.medical-records.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Kembali</a>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Hewan</p>
                    <p class="text-sm font-medium text-gray-900">{{ $medicalRecord->pet->name }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Pemilik</p>
                    <p class="text-sm font-medium text-gray-900">{{ $medicalRecord->pet->customer->name }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Layanan</p>
                    <p class="text-sm font-medium text-gray-900">{{ $medicalRecord->reservation->service->name }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Berat Badan</p>
                    <p class="text-sm font-medium text-gray-900">{{ $medicalRecord->weight ? $medicalRecord->weight . ' kg' : '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Suhu Tubuh</p>
                    <p class="text-sm font-medium text-gray-900">{{ $medicalRecord->body_temperature ? $medicalRecord->body_temperature . ' °C' : '-' }}</p>
                </div>
            </div>

            <div class="md:col-span-2 space-y-4">
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Keluhan</p>
                    <p class="text-sm text-gray-700">{{ $medicalRecord->complaint ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Hasil Pemeriksaan</p>
                    <p class="text-sm text-gray-700">{{ $medicalRecord->examination_result ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Diagnosis</p>
                    <p class="text-sm text-gray-700">{{ $medicalRecord->diagnosis ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Tindakan Medis</p>
                    <p class="text-sm text-gray-700">{{ $medicalRecord->medical_action ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Obat / Resep</p>
                    <p class="text-sm text-gray-700">{{ $medicalRecord->prescription ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Catatan Dokter</p>
                    <p class="text-sm text-gray-700">{{ $medicalRecord->doctor_notes ?? '-' }}</p>
                </div>
                @if($medicalRecord->next_control_date)
                    <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
                        <p class="text-xs font-semibold text-blue-400 uppercase">Jadwal Kontrol Berikutnya</p>
                        <p class="text-sm font-medium text-blue-900">{{ \Carbon\Carbon::parse($medicalRecord->next_control_date)->format('d/m/Y') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-doctor-layout>