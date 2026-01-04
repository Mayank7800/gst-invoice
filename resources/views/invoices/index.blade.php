@extends('layouts.app')
@section('title', ' Inovice')
@section('page_title', ' Inovice')
@section('content')
<div class="container mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Invoices</h2>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Invoice
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Filter Section (optional for future use) --}}
    {{-- 
    <form method="GET" action="{{ route('invoices.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="invoice_no" value="{{ request('invoice_no') }}" class="form-control" placeholder="Search by Invoice No">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                <option value="Unpaid" {{ request('status') == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">
                <i class="fa fa-filter"></i> Filter
            </button>
        </div>
    </form>
    --}}

    {{-- Invoices Table --}}
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Invoice No</th>
                    <th>Seller</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th class="text-end">Total (₹)</th>
                    {{-- <th>Status</th> --}}
                    <th style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $index => $inv)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $inv->invoice_no }}</strong></td>
                        <td>{{ $inv->seller->name ?? '—' }}</td>
                        <td>{{ $inv->customer->name ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($inv->invoice_date)->format('d M Y') }}</td>
                        <td class="text-end">{{ number_format($inv->total_invoice_amount, 2) }}</td>
                        {{-- <td>   @if($inv->status === 'Paid')    <span class="badge bg-success">Paid</span>    @elseif($inv->status === 'Unpaid')    <span class="badge bg-warning text-dark">Unpaid</span>    @else    <span class="badge bg-secondary">{{ $inv->status }}</span> @endif    </td> --}}
                        <td class="text-nowrap">
                            <a href="{{ route('invoices.show', $inv->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('invoices.edit', $inv->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('invoices.destroy', $inv->id) }}" method="POST" class="d-inline-block"
                                  onsubmit="return confirm('Are you sure you want to delete this invoice?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            No invoices found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($invoices, 'links'))
        <div class="mt-3">
            {{ $invoices->appends(request()->query())->links() }}
        </div>
    @endif

</div>
@endsection
