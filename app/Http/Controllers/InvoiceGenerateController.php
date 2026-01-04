<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InvoiceGenerateController extends Controller
{
    // Optional: list all invoices
    public function index()
    {
        $invoices = Invoice::with(['seller', 'customer'])->get();
        return view('invoices.index', compact('invoices'));
    }

    // Show single invoice template
    public function template($id)
    {
        $invoice = Invoice::with([
            'seller',
            'customer',
            'consignee',
            'items.product',
            'taxSummaries'
        ])->findOrFail($id);

        return view('invoices.template', compact('invoice'));
    }
}
