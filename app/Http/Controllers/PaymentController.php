<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $invoices = Invoice::all();
        return view('payments.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_id'=>'required',
            'payment_date'=>'required',
            'amount'=>'required|numeric',
            'payment_mode'=>'required'
        ]);

        Payment::create($request->all());
        return redirect()->route('payments.index')->with('success','Payment added.');
    }

    public function edit(Payment $payment)
    {
        $invoices = Invoice::all();
        return view('payments.edit', compact('payment','invoices'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'invoice_id'=>'required',
            'payment_date'=>'required',
            'amount'=>'required|numeric',
            'payment_mode'=>'required'
        ]);

        $payment->update($request->all());
        return redirect()->route('payments.index')->with('success','Payment updated.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success','Payment deleted.');
    }
}
