<?php

namespace App\Http\Controllers;

use App\Models\Expencess;
use Illuminate\Http\Request;

class ExpencessController extends Controller
{
    public function index() {
        $expencess = Expencess::all();
        $expencess = Expencess::orderBy('id', 'asc')->get();
        $calculation = $this->calculation();

        return view('expencess.index', compact('expencess', 'calculation'));
    }

    public function create() {
        return view('expencess.create');
    }

    public function store( Request $request) {
        $data = $request->validate([
            'naration_date'     => 'required|date',
            'naration'          => 'required|string|max:100',
            'amt_type'          => 'required|string',
            'credit_amt'        => 'required|numeric',
            'debit_amt'         => 'required|numeric',
        ]);

        Expencess::create($data);
        return redirect()->route('expencess.index')->with(['Sucess', 'Added Sucesfuly']);
    }

    public function show($id) {
        $expencess = Expencess::findOrFail($id);
        return view('expencess.show', compact('expencess'));
    }

    // Show form to edit an existing expencess
    public function edit($id) {
        $expencess = Expencess::findOrFail($id);
        return view('expencess.edit', compact('expencess'));
    }

    // Update an existing expencess
    public function update(Request $request, $id) {
        $data = $request->validate([
            'naration_date' => 'required|date',
            'naration'      => 'required|string|max:100',
            'amt_type'      => 'required|string|in:credit,debit',
            'credit_amt'    => 'nullable|numeric|min:0',
            'debit_amt'     => 'nullable|numeric|min:0',
        ]);

        if ($data['amt_type'] === 'credit') {
            $data['debit_amt'] = 0.00;
        } else {
            $data['credit_amt'] = 0.00;
        }

        $expencess = Expencess::findOrFail($id);
        $expencess->update($data);

        return redirect()->route('expencess.index')->with('success', 'Updated successfully');
    }

    public function destroy($id) {
        $expencess = Expencess::findOrFail($id);
        $expencess->delete();
        return redirect()->route('expencess.index')->with('success', 'Deleted successfully');
    }

    public function calculation()
    {
        $totalExpences = Expencess::select('credit_amt', 'debit_amt')->get();

        $totalCredit = $totalExpences->sum('credit_amt');
        $totalDebit  = $totalExpences->sum('debit_amt');

        if ($totalCredit == $totalDebit) {
            $status = 'Balanced';
            $difference = 0;
        } elseif ($totalCredit > $totalDebit) {
            $status = 'Profit';
            $difference = $totalCredit - $totalDebit;
        } else {
            $status = 'Loss';
            $difference = $totalDebit - $totalCredit;
        }

        return[
            'total_credit' => $totalCredit,
            'total_debit'  => $totalDebit,
            'status'       => $status,
            'difference'   => $difference,
        ];
    }

}
