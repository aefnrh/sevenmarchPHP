<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Pet;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    public function confirm(Request $request, string $number)
    {
        $reservation = Reservation::where('reservation_number', $number)
            ->with(['customer', 'pet', 'service', 'doctor'])
            ->firstOrFail();

        // Build WhatsApp message
        $customer = $reservation->customer;
        $pet = $reservation->pet;
        $service = $reservation->service;
        $doctor = $reservation->doctor;

        $message = "Halo Seven March Pet Care, saya ingin mengonfirmasi reservasi:\n\n";
        $message .= "*Nomor Reservasi:* " . $reservation->reservation_number . "\n";
        $message .= "*Nama Pemilik:* " . $customer->name . "\n";
        $message .= "*Nomor Telepon:* " . $customer->phone . "\n";
        $message .= "*Nama Hewan:* " . $pet->name . "\n";
        $message .= "*Jenis Layanan:* " . ($service ? $service->name : '-') . "\n";
        $message .= ($doctor ? "*Dokter:* " . $doctor->name . "\n" : "");
        $message .= "*Tanggal Kunjungan:* " . $reservation->reservation_date->format('d/m/Y') . "\n";
        $message .= "*Waktu:* " . $reservation->reservation_time . "\n";
        $message .= "*Keluhan:* " . ($reservation->complaint ?? '-') . "\n\n";
        $message .= "Terima kasih.";

        $waUrl = 'https://wa.me/6287784461160?text=' . urlencode($message);

        return view('public.reservasi-confirm', compact('reservation', 'waUrl'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'owner_phone' => 'required|string|max:20',
            'owner_address' => 'nullable|string|max:255',
            'pet_name' => 'required|string|max:100',
            'pet_species' => 'required|in:anjing,kucing,burung,lainnya',
            'pet_breed' => 'nullable|string|max:100',
            'pet_gender' => 'required|in:jantan,betina',
            'service_id' => 'required|exists:services,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'complaint' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                // Find or create customer by phone
                $customer = Customer::where('phone', $validated['owner_phone'])->first();

                if (!$customer) {
                    $customer = Customer::create([
                        'register_number' => 'REG-' . str_pad(Customer::count() + 1, 4, '0', STR_PAD_LEFT),
                        'name' => $validated['owner_name'],
                        'phone' => $validated['owner_phone'],
                        'address' => $validated['owner_address'],
                        'registered_at' => now(),
                    ]);
                } else {
                    // Update customer info if provided
                    $customer->update([
                        'name' => $validated['owner_name'],
                        'address' => $validated['owner_address'] ?? $customer->address,
                    ]);
                }

                // Create pet
                $pet = Pet::create([
                    'pet_number' => 'PET-' . str_pad(Pet::count() + 1, 4, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'name' => $validated['pet_name'],
                    'species' => $validated['pet_species'],
                    'breed' => $validated['pet_breed'],
                    'gender' => $validated['pet_gender'],
                    'registered_at' => now(),
                ]);

                // Get service for duration check
                $service = Service::find($validated['service_id']);

                // Create reservation
                $reservation = Reservation::create([
                    'reservation_number' => 'RSV-' . now()->format('Ymd') . '-' . str_pad(Reservation::whereDate('created_at', now()->toDateString())->count() + 1, 3, '0', STR_PAD_LEFT),
                    'customer_id' => $customer->id,
                    'pet_id' => $pet->id,
                    'doctor_id' => $validated['doctor_id'],
                    'service_id' => $validated['service_id'],
                    'reservation_date' => $validated['reservation_date'],
                    'reservation_time' => $validated['reservation_time'],
                    'status' => 'menunggu_konfirmasi',
                    'source' => 'website',
                    'complaint' => $validated['complaint'],
                    'whatsapp_sent' => false,
                ]);
            });

            return redirect()->route('public.reservasi.confirm', ['number' => $reservation->reservation_number])
                ->with('success', 'Reservasi berhasil dibuat. Silakan konfirmasi lewat WhatsApp.');

        } catch (\Exception $e) {
            Log::error('Reservation error: ' . $e->getMessage());

            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat reservasi. Silakan coba lagi.');
        }
    }
}