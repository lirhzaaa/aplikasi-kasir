<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('name')->get();
        return view('staff.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('staff.customers.create');
    }

    public function store(CustomerRequest $request)
    {
        Customer::create($request->validated());
        return redirect()->route('staff.customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function show(Customer $customer)
    {
        $userId = Auth::user()->id;

        $customer->load(['sales' => function($query) use ($userId) {
            $query->where('user_id', $userId);
        }, 'sales.saleDetails.product']);

        return view('staff.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('staff.customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());
        return redirect()->route('staff.customers.index')
            ->with('success', 'Pelanggan berhasil diperbarui');
    }

    public function destroy(Customer $customer)
    {
        $userId = Auth::user()->id; 
        if ($customer->sales()->where('user_id', $userId)->count() > 0) {
            return redirect()->route('staff.customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena sudah terkait dengan penjualan');
        }

        if ($customer->sales()->count() > 0) {
            return redirect()->route('staff.customers.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena sudah terkait dengan penjualan oleh pengguna lain');
        }

        $customer->delete();
        return redirect()->route('staff.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus');
    }
}
