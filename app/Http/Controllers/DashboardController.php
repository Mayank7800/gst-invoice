<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalInvoices = Invoice::count();
        $totalCustomers = Customer::count();
        $totalAmount = Invoice::sum('total_invoice_amount'); // assumes you have 'total' column
        $pendingPayments = Invoice::where('total_invoice_amount')->sum('total_invoice_amount'); // filter by status

        $recentInvoices = Invoice::with('customer')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();

        return view('dashboard', compact(
            'totalInvoices',
            'totalCustomers',
            'totalAmount',
            'pendingPayments',
            'recentInvoices'
        ));
    }
}
