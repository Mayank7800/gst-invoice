<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'city'        => 'nullable|string|max:100',
            'state'       => 'nullable|string|max:100',
            'state_code'  => 'nullable|string|max:10',
            'pincode'     => 'nullable|string|max:10',
            'gstin'       => 'nullable|string|max:20',
            'contact_no'  => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:100',
        ]);

        Customer::create($data);
        return redirect()->route('customers.index')
                         ->with('success', 'Customer created successfully');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'city'        => 'nullable|string|max:100',
            'state'       => 'nullable|string|max:100',
            'state_code'  => 'nullable|string|max:10',
            'pincode'     => 'nullable|string|max:10',
            'gstin'       => 'nullable|string|max:20',
            'contact_no'  => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:100',
        ]);

        $customer->update($data);
        return redirect()->route('customers.index')
                         ->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')
                         ->with('success', 'Customer deleted successfully');
    }
}
