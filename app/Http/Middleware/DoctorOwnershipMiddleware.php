<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Reservation;
use App\Models\MedicalRecord;

class DoctorOwnershipMiddleware
{
    public function handle(Request $request, Closure $next, string $modelType = 'reservation'): Response
    {
        $user = $request->user();

        if (!$user || !$user->isDokter()) {
            abort(403, 'Akses hanya untuk dokter.');
        }

        $id = $request->route('id') ?? $request->route('reservation') ?? $request->route('medical_record');

        if ($modelType === 'reservation' && $id) {
            $reservation = Reservation::find($id);
            if (!$reservation || !$reservation->doctor_id ||
                $reservation->doctor->user_id !== $user->id) {
                abort(403, 'Anda hanya dapat mengakses pemeriksaan yang ditugaskan kepadanya.');
            }
        }

        if ($modelType === 'medical_record' && $id) {
            $medicalRecord = MedicalRecord::find($id);
            if (!$medicalRecord || $medicalRecord->doctor->user_id !== $user->id) {
                abort(403, 'Anda hanya dapat mengakses rekam medis yang ditangani Anda.');
            }
        }

        return $next($request);
    }
}