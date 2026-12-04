<x-doctor-layout>
    <x-slot name="title">Detail Pasien - Seven March Pet Care</x-slot>
    <x-slot name="pageTitle">Detail Hewan</x-slot>
    <x-slot name="pageSubtitle">{{ $pet->name }}</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Hewan</h3>
            <dl class="space-y-4">
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Nama Hewan</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $pet->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">No. Identitas</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $pet->pet_number }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Jenis</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ ucfirst($pet->species) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Ras</dt>
                    <dd class="text-sm text-gray-700">{{ $pet->breed ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Jenis Kelamin</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ ucfirst($pet->gender) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Pemilik</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $pet->customer->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-sm text-gray-500">Telepon Pemilik</dt>
                    <dd class="text-sm font-medium text-gray-900">{{ $pet->customer->phone }}</td>
                </div>
            </dl>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Riwayat Rekam Medis</h3>
            @if($pet->medicalRecords->count() > 0)
                <div class="space-y-4">
                    @foreach($pet->medicalRecords as $record)
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-semibold text-green-600">{{ $record->record_number }}</span>
                                <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($record->examination_date)->format('d/m/Y') }}</span>
                            </div>
                            <p class="text-sm text-gray-700 mb-1"><strong>Diagnosis:</strong> {{ $record->diagnosis ?? '-' }}</p>
                            <p class="text-sm text-gray-700 mb-1"><strong>Tindakan:</strong> {{ $record->medical_action ?? '-' }}</p>
                            <p class="text-sm text-gray-700 mb-1"><strong>Dokter:</strong> {{ $record->doctor->name }}</p>
                            @if($record->next_control_date)
                                <p class="text-sm text-gray-500"><strong>Kontrol:</strong> {{ \Carbon\Carbon::parse($record->next_control_date)->format('d/m/Y') }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 text-center py-4">Belum ada rekam medis.</p>
            @endif
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <a href="{{ route('doctor.patients.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-700 font-medium">Kembali</a>
    </div>
</x-doctor-layout>