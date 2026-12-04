<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reservation;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function customers(Request $request)
    {
        $query = Customer::withCount('pets')->withCount('reservations');

        if ($request->filled('date_from')) {
            $query->whereDate('registered_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('registered_at', '<=', $request->date_to);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.customers', compact('customers'));
    }

    public function reservations(Request $request)
    {
        $query = Reservation::with(['customer', 'pet', 'doctor', 'service']);

        if ($request->filled('date_from')) {
            $query->whereDate('reservation_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('reservation_date', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->latest()->paginate(15)->withQueryString();
        $statuses = ['menunggu_konfirmasi', 'dikonfirmasi', 'dijadwalkan', 'sedang_diperiksa', 'selesai', 'dibatalkan'];

        return view('admin.reports.reservations', compact('reservations', 'statuses'));
    }

    public function medical(Request $request)
    {
        $query = MedicalRecord::with(['pet.customer', 'doctor']);

        if ($request->filled('date_from')) {
            $query->whereDate('examination_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('examination_date', '<=', $request->date_to);
        }

        $medicalRecords = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.medical', compact('medicalRecords'));
    }

    public function settings()
    {
        return view('admin.settings');
    }
}