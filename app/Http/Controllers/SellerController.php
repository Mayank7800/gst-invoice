<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::all();
        return view('sellers.index', compact('sellers'));
    }

    public function create()
    {
        return view('sellers.create');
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
            'gstin'       => 'required|string|max:20',
            'pan_no'      => 'nullable|string|max:20',
            'cin'         => 'required|string|max:30',
            'contact_no'  => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:100',
        ]);

        Seller::create($data);
        return redirect()->route('sellers.index')
                         ->with('success', 'Seller created successfully');
    }

    public function edit(Seller $seller)
    {
        return view('sellers.edit', compact('seller'));
    }

    public function update(Request $request, Seller $seller)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'required|string',
            'city'        => 'nullable|string|max:100',
            'state'       => 'nullable|string|max:100',
            'state_code'  => 'nullable|string|max:10',
            'pincode'     => 'nullable|string|max:10',
            'gstin'       => 'required|string|max:20',
            'pan_no'      => 'nullable|string|max:20',
            'cin'         => 'required|string|max:30',
            'contact_no'  => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:100',
        ]);

        $seller->update($data);
        return redirect()->route('sellers.index')
                         ->with('success', 'Seller updated successfully');
    }
    public function show(Seller $seller)
    {
        return view('sellers.show', compact('seller'));
    }
    public function destroy(Seller $seller)
    {
        $seller->delete();
        return redirect()->route('sellers.index')
                         ->with('success', 'Seller deleted successfully');
    }
}
