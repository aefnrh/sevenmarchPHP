<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('pets')->with('pets');

        // Search by name, phone, register number, or pet name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('register_number', 'like', "%{$search}%")
                  ->orWhereHas('pets', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'register_number' => 'required|string|max:20|unique:customers',
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', Rule::unique('customers')],
            'address' => 'nullable|string|max:255',
            'registered_at' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            Customer::create($validated);
        });

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $customer->load('pets');
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'register_number' => ['required', 'string', 'max:20', Rule::unique('customers')->ignore($customer->id)],
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', Rule::unique('customers')->ignore($customer->id)],
            'address' => 'nullable|string|max:255',
            'registered_at' => 'required|date',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        // Check if customer has pets or reservations
        if ($customer->pets()->count() > 0 || $customer->reservations()->count() > 0) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena memiliki data hewan atau reservasi.');
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}