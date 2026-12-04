<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $doctor = auth()->user()->doctor;
        $schedules = $doctor->schedules()->latest()->paginate(10);

        // Today's appointments for this doctor
        $today = now()->toDateString();
        $appointments = Reservation::where('doctor_id', $doctor->id)
            ->whereDate('reservation_date', $today)
            ->with(['customer', 'pet', 'service'])
            ->orderBy('reservation_time')
            ->get();

        return view('doctor.schedules.index', compact('schedules', 'appointments'));
    }
}