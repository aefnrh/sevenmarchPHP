<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $query = Pet::with('customer');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('pet_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $pets = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pets.index', compact('pets'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        return view('admin.pets.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_number' => 'required|string|max:20|unique:pets',
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:100',
            'species' => 'required|in:anjing,kucing,burung,lainnya',
            'breed' => 'nullable|string|max:100',
            'gender' => 'required|in:jantan,betina',
            'birth_date' => 'nullable|date',
            'estimated_age' => 'nullable|string|max:50',
            'last_weight' => 'nullable|numeric',
            'color_marks' => 'nullable|string|max:255',
            'registered_at' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            Pet::create($validated);
        });

        return redirect()->route('admin.pets.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function show(Pet $pet)
    {
        $pet->load('customer');
        return view('admin.pets.show', compact('pet'));
    }

    public function edit(Pet $pet)
    {
        $customers = Customer::orderBy('name')->get();
        return view('admin.pets.edit', compact('pet', 'customers'));
    }

    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'pet_number' => ['required', 'string', 'max:20', Rule::unique('pets')->ignore($pet->id)],
            'customer_id' => 'required|exists:customers,id',
            'name' => 'required|string|max:100',
            'species' => 'required|in:anjing,kucing,burung,lainnya',
            'breed' => 'nullable|string|max:100',
            'gender' => 'required|in:jantan,betina',
            'birth_date' => 'nullable|date',
            'estimated_age' => 'nullable|string|max:50',
            'last_weight' => 'nullable|numeric',
            'color_marks' => 'nullable|string|max:255',
            'registered_at' => 'required|date',
        ]);

        $pet->update($validated);

        return redirect()->route('admin.pets.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->reservations()->count() > 0 || $pet->medicalRecords()->count() > 0) {
            return back()->with('error', 'Hewan tidak dapat dihapus karena memiliki data reservasi atau rekam medis.');
        }

        $pet->delete();

        return redirect()->route('admin.pets.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }
}