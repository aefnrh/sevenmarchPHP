<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Customer;
use App\Models\Pet;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['customer', 'pet', 'doctor', 'service']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reservation_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reservations = $query->latest()->paginate(10)->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $pets = Pet::with('customer')->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();

        return view('admin.reservations.create', compact('customers', 'pets', 'doctors', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'pet_id' => 'required|exists:pets,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'service_id' => 'required|exists:services,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'status' => 'required|in:menunggu_konfirmasi,dikonfirmasi,dijadwalkan,sedang_diperiksa,selesai,dibatalkan',
            'source' => 'required|in:website,admin',
            'complaint' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            Reservation::create($validated);
        });

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil dibuat.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['customer', 'pet', 'doctor', 'service', 'medicalRecord']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu_konfirmasi,dikonfirmasi,dijadwalkan,sedang_diperiksa,selesai,dibatalkan',
        ]);

        $oldStatus = $reservation->status;
        $reservation->update([
            'status' => $validated['status'],
            'confirmed_by' => auth()->id(),
            'confirmed_at' => now(),
        ]);

        return back()->with('success', 'Status reservasi diubah dari ' . ucfirst(str_replace('_', ' ', $oldStatus)) . ' menjadi ' . ucfirst(str_replace('_', ' ', $validated['status'])));
    }

    public function destroy(Reservation $reservation)
    {
        if ($reservation->medicalRecord) {
            return back()->with('error', 'Reservasi tidak dapat dihapus karena sudah memiliki rekam medis.');
        }

        $reservation->delete();

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservasi berhasil dihapus.');
    }
}