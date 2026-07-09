<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;

class CustomerController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $customers = Customer::latest()->paginate(10);
        
        if ($request->ajax()) {
            return view('master.customers.table', compact('customers'))->render();
        }

        return view('master.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('master.customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::create($request->validated());
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pelanggan berhasil ditambahkan!', 'customer' => $customer]);
        }

        return redirect()->route('master.customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('master.customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update($request->validated());
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pelanggan berhasil diperbarui!']);
        }

        return redirect()->route('master.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Pelanggan berhasil dihapus!']);
        }

        return redirect()->route('master.customers.index')->with('success', 'Customer deleted successfully.');
    }
}
