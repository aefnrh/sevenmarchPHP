<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->latest()->paginate(10);
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'specialization' => 'nullable|string|max:100',
            'license_number' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'dokter',
                'phone' => $validated['phone'] ?? null,
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'specialization' => $validated['specialization'] ?? null,
                'license_number' => $validated['license_number'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('user');
        return view('admin.doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('user');
        return view('admin.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($doctor->user_id)],
            'specialization' => 'nullable|string|max:100',
            'license_number' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        DB::transaction(function () use ($doctor, $validated) {
            $doctor->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ]);

            $doctor->update([
                'name' => $validated['name'],
                'specialization' => $validated['specialization'] ?? null,
                'license_number' => $validated['license_number'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);
        });

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        $doctor->user->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Akun dokter berhasil dihapus.');
    }
}