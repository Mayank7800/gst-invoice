@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <!-- Summary Cards -->
    <div class="card-soft p-4 bg-white">
        <h6 class="text-muted mb-1">Total Invoices</h6>
        <h3 class="fw-semibold mb-0">{{ $totalInvoices }}</h3>
    </div>
    <div class="card-soft p-4 bg-white">
        <h6 class="text-muted mb-1">Total Customers</h6>
        <h3 class="fw-semibold mb-0">{{ $totalCustomers }}</h3>
    </div>
    <div class="card-soft p-4 bg-white">
        <h6 class="text-muted mb-1">Total Amount</h6>
        <h3 class="fw-semibold mb-0">₹ {{ number_format($totalAmount, 2) }}</h3>  
         {{----}}
    </div>
    <div class="card-soft p-4 bg-white">
        <h6 class="text-muted mb-1">Pending Payments</h6>
        <h3 class="fw-semibold mb-0 text-red-600">₹ {{ number_format($pendingPayments, 2) }}</h3>
         {{-- {{ number_format($pendingPayments, 2) }} --}}
    </div>
</div>


<!-- Recent Invoices -->
<div class="card-soft bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Recent Invoices</h5>
        <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Invoice No</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentInvoices as $invoice)
                    <tr>
                         <td>{{ $loop->iteration }}</td>
                        {{-- <td type ="hidden">{{ $invoice->id }}</td> --}}
                        <td>{{ $invoice->invoice_no }}</td>
                        <td>{{ $invoice->customer->name ?? '-' }}</td>
                        <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                        <td>₹ {{ number_format($invoice->total_invoice_amount	, 2) }}</td>
                        {{-- <td>
                            @php
                                $status = strtolower($invoice->status);
                                $badgeClass = match($status) {
                                    'paid' => 'bg-success',
                                    'pending' => 'bg-warning text-dark',
                                    'overdue' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $invoice->status }}</span>
                        </td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No invoices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
