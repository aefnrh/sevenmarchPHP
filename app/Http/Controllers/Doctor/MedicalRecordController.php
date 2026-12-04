<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\Reservation;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $doctor = auth()->user()->doctor;

        $query = MedicalRecord::where('doctor_id', $doctor->id)
            ->with(['pet.customer', 'reservation']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('record_number', 'like', "%{$search}%")
                  ->orWhereHas('pet', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $medicalRecords = $query->latest()->paginate(10)->withQueryString();

        return view('doctor.medical-records.index', compact('medicalRecords'));
    }

    public function create(Reservation $reservation)
    {
        $doctor = auth()->user()->doctor;

        // Verify doctor owns this reservation
        if ($reservation->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }

        // Check if medical record already exists
        if ($reservation->medicalRecord) {
            return redirect()->route('doctor.medical-records.show', $reservation->medicalRecord)
                ->with('info', 'Rekam medis untuk reservasi ini sudah ada.');
        }

        $reservation->load(['pet.customer', 'service', 'doctor']);

        return view('doctor.medical-records.create', compact('reservation'));
    }

    public function store(Request $request, Reservation $reservation)
    {
        $doctor = auth()->user()->doctor;

        if ($reservation->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }

        $validated = $request->validate([
            'weight' => 'nullable|numeric',
            'body_temperature' => 'nullable|numeric',
            'complaint' => 'nullable|string',
            'examination_result' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'medical_action' => 'nullable|string',
            'prescription' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
            'next_control_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($reservation, $validated, $doctor) {
            MedicalRecord::create([
                'record_number' => 'MR-' . str_pad(MedicalRecord::count() + 1, 4, '0', STR_PAD_LEFT),
                'reservation_id' => $reservation->id,
                'pet_id' => $reservation->pet_id,
                'doctor_id' => $doctor->id,
                'created_by' => auth()->id(),
                'examination_date' => now(),
                'weight' => $validated['weight'] ?? null,
                'body_temperature' => $validated['body_temperature'] ?? null,
                'complaint' => $validated['complaint'] ?? null,
                'examination_result' => $validated['examination_result'] ?? null,
                'diagnosis' => $validated['diagnosis'] ?? null,
                'medical_action' => $validated['medical_action'] ?? null,
                'prescription' => $validated['prescription'] ?? null,
                'doctor_notes' => $validated['doctor_notes'] ?? null,
                'next_control_date' => $validated['next_control_date'] ?? null,
            ]);

            // Update reservation status
            $reservation->update(['status' => 'selesai']);
        });

        return redirect()->route('doctor.medical-records.index')
            ->with('success', 'Rekam medis berhasil disimpan.');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $doctor = auth()->user()->doctor;

        if ($medicalRecord->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak memiliki akses ke rekam medis ini.');
        }

        $medicalRecord->load(['pet.customer', 'reservation.service', 'createdBy']);

        return view('doctor.medical-records.show', compact('medicalRecord'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $doctor = auth()->user()->doctor;

        if ($medicalRecord->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak dapat mengubah rekam medis ini.');
        }

        $validated = $request->validate([
            'weight' => 'nullable|numeric',
            'body_temperature' => 'nullable|numeric',
            'complaint' => 'nullable|string',
            'examination_result' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'medical_action' => 'nullable|string',
            'prescription' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
            'next_control_date' => 'nullable|date',
        ]);

        $medicalRecord->update([
            ...$validated,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('doctor.medical-records.show', $medicalRecord)
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }
}