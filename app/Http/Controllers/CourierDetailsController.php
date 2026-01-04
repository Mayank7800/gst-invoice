<?php

namespace App\Http\Controllers;

use App\Models\CourierDetails;
use Illuminate\Http\Request;

class CourierDetailsController extends Controller
{
    // Display a list of all courier details
    public function index() {
        $couriers = CourierDetails::orderBy('id', 'asc')->get();
        
        return view('courier_details.index', compact('couriers'));
    }

    // Show the form to create a new courier detail
    public function create() {
        return view('courier_details.create');
    }

    // Store a new courier detail in the database
    public function store(Request $request) {
        $data = $request->validate([
            'date'            => 'required|date',
            'name'            => 'required|string|max:150',
            'contact_number'  => 'required|numeric',
            'courier_type'    => 'required|string|max:50',
            'track_no'        => 'required|string|max:100',
            'item'            => 'required|string|max:255',
            'courier_address' => 'required|string|max:255',
        ]);

        CourierDetails::create($data);

        return redirect()->route('courier_details.index')->with('success', 'Courier details added successfully.');
    }

    // Show a single courier detail
    public function show($id) {
        $courier = CourierDetails::findOrFail($id);
        return view('courier_details.show', compact('courier'));
    }

    // Show the form to edit an existing courier detail
    public function edit($id) {
        $courier = CourierDetails::findOrFail($id);
        return view('courier_details.edit', compact('courier'));
    }

    // Update an existing courier detail
    public function update(Request $request, $id) {
        $courier = CourierDetails::findOrFail($id);

        $data = $request->validate([
            'date'            => 'required|date',
            'name'            => 'required|string|max:150',
            'contact_number'  => 'required|numeric',
            'courier_type'    => 'required|string|max:50',
            'track_no'        => 'required|string|max:100',
            'item'            => 'required|string|max:255',
            'courier_address' => 'required|string|max:255',
        ]);

        $courier->update($data);

        return redirect()->route('courier_details.index')->with('success', 'Courier details updated successfully.');
    }

    // Delete a courier detail
    public function destroy($id) {
        $courier = CourierDetails::findOrFail($id);
        $courier->delete();

        return redirect()->route('courier_details.index')->with('success', 'Courier details deleted successfully.');
    }
}
