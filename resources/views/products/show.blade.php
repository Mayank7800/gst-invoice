@extends('layouts.app')
@section('title', 'Product Details')
@section('page_title', 'Product Details')
@section('content')
<div class="container mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Product Details</h2>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i> Back to Products
        </a>
    </div>

    {{-- Product Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $product->name }}</h5>
            <span class="badge bg-light text-primary fs-6">{{ strtoupper($product->unit ?? '-') }}</span>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Seller:</strong> {{ $product->seller->name ?? 'N/A' }}</p>
                    <p class="mb-1"><strong>HSN/SAC:</strong> {{ $product->hsn_sac ?? '—' }}</p>
                    <p class="mb-1"><strong>Unit:</strong> {{ strtoupper($product->unit ?? '-') }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Rate (₹):</strong> {{ number_format($product->rate, 2) }}</p>
                    <p class="mb-1"><strong>Rate with Tax (₹):</strong> {{ number_format($product->rate_with_tax, 2) }}</p>
                </div>
            </div>

            <hr>

            <div class="row g-3 mb-3 text-center">
                <div class="col-md-4">
                    <div class="p-3 border rounded bg-light">
                        <h6 class="mb-1">CGST</h6>
                        <span class="fw-bold">{{ number_format($product->cgst_rate, 2) }}%</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded bg-light">
                        <h6 class="mb-1">SGST</h6>
                        <span class="fw-bold">{{ number_format($product->sgst_rate, 2) }}%</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded bg-light">
                        <h6 class="mb-1">IGST</h6>
                        <span class="fw-bold">{{ number_format($product->igst_rate, 2) }}%</span>
                    </div>
                </div>
            </div>

            @if(!empty($product->description))
                <div class="mt-3">
                    <strong>Description:</strong>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="mt-4 d-flex gap-2">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
            <i class="fa fa-edit me-1"></i> Edit Product
        </a>
        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this product?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fa fa-trash me-1"></i> Delete
            </button>
        </form>
    </div>

</div>
@endsection
