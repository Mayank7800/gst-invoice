@extends('layouts.app')
@section('title', 'Seller Details')
@section('page_title', 'Seller Details')
@section('content')
<div class="container mt-5">

    <!-- Header with actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-2">Seller Details</h2>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('sellers.index') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('sellers.edit', $seller) }}" class="btn btn-warning">
                <i class="fa fa-edit"></i> Edit
            </a>
        </div>
    </div>

    <!-- Seller Info Card -->
    <div class="card shadow-sm mb-4 border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <strong>Company Information</strong>
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">ID</div>
                <div class="col-md-9">{{ $seller->id }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">Name</div>
                <div class="col-md-9">{{ $seller->name }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">Address</div>
                <div class="col-md-9">
                    {{ $seller->address }}<br>
                    @if($seller->city || $seller->state || $seller->pincode)
                        {{ $seller->city ? $seller->city . ',' : '' }}
                        {{ $seller->state ? ' ' . $seller->state : '' }}
                        {{ $seller->pincode ? ' - ' . $seller->pincode : '' }}
                    @endif
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">State (Code)</div>
                <div class="col-md-9">
                    {{ $seller->state ? $seller->state . ($seller->state_code ? " ($seller->state_code)" : '') : '—' }}
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">GSTIN</div>
                <div class="col-md-9">{{ $seller->gstin }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">PAN</div>
                <div class="col-md-9">{{ $seller->pan_no ?? '—' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">CIN</div>
                <div class="col-md-9">{{ $seller->cin ?? '—' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">Contact</div>
                <div class="col-md-9">{{ $seller->contact_no ?? '—' }}</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3 fw-semibold">Email</div>
                <div class="col-md-9">{{ $seller->email ?? '—' }}</div>
            </div>
            <div class="row mb-0 text-muted small">
                <div class="col-md-3 fw-semibold">Created At</div>
                <div class="col-md-9">{{ $seller->created_at }}</div>
            </div>
            <div class="row mb-0 text-muted small">
                <div class="col-md-3 fw-semibold">Updated At</div>
                <div class="col-md-9">{{ $seller->updated_at }}</div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Products of {{ $seller->name }}</h3>
        <a href="{{ route('products.create', ['seller_id' => $seller->id]) }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add New Product
        </a>
    </div>

    @if($seller->products->count())
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name & Description</th>
                                <th>HSN/SAC</th>
                                <th>Unit</th>
                                <th class="text-end">Rate (₹)</th>
                                <th class="text-end">CGST %</th>
                                <th class="text-end">SGST %</th>
                                <th class="text-end">IGST %</th>
                                <th class="text-end">Rate w/ Tax (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($seller->products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    @if($product->description)
                                        <small class="text-muted">{{ Str::limit($product->description, 80) }}</small>
                                    @endif
                                </td>
                                <td>{{ $product->hsn_sac ?? '—' }}</td>
                                <td>{{ strtoupper($product->unit) }}</td>
                                <td class="text-end">{{ number_format($product->rate, 2) }}</td>
                                <td class="text-end">{{ number_format($product->cgst_rate, 2) }}</td>
                                <td class="text-end">{{ number_format($product->sgst_rate, 2) }}</td>
                                <td class="text-end">{{ number_format($product->igst_rate, 2) }}</td>
                                <td class="text-end">{{ number_format($product->rate_with_tax, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 text-end">
                    <a href="{{ route('products.bySeller', $seller->id) }}" class="btn btn-outline-primary">
                        View All Products
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info mt-3">
            No products added for this seller.
        </div>
    @endif

</div>
@endsection
