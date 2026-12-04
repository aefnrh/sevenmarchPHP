<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Pet;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $doctor = auth()->user()->doctor;

        $query = Reservation::where('doctor_id', $doctor->id)
            ->with(['customer', 'pet', 'service'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('pet', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%");
                })->orWhereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%")
                       ->orWhere('phone', 'like', "%{$search}%");
                });
            });
        }

        $patients = $query->paginate(10)->withQueryString();

        return view('doctor.patients.index', compact('patients'));
    }

    public function show(Pet $pet)
    {
        $doctor = auth()->user()->doctor;

        // Verify this pet has a reservation with this doctor
        $hasReservation = Reservation::where('doctor_id', $doctor->id)
            ->where('pet_id', $pet->id)
            ->exists();

        if (!$hasReservation) {
            abort(403, 'Anda tidak memiliki akses ke hewan ini.');
        }

        $pet->load(['customer', 'reservations.medicalRecord', 'medicalRecords']);

        return view('doctor.patients.show', compact('pet'));
    }
}