@extends('layouts.app')
@section('title', ' Product')
@section('page_title', ' Product')
@section('content')
<div class="container mt-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Products</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add New Product
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 🔎 Filter Section --}}
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4 align-items-end">
        <div class="col-md-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, HSN, or description">
        </div>

        <div class="col-md-2">
            <select name="seller_id" class="form-select" onchange="this.form.submit()">
                <option value="">Filter by Seller</option>
                @foreach($sellers as $seller)
                    <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                        {{ $seller->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-1">
            <input type="number" name="min_rate" value="{{ request('min_rate') }}" class="form-control" placeholder="Min ₹">
        </div>

        <div class="col-md-1">
            <input type="number" name="max_rate" value="{{ request('max_rate') }}" class="form-control" placeholder="Max ₹">
        </div>

        <div class="col-md-1">
            <select name="unit" class="form-select" onchange="this.form.submit()">
                <option value=""> Unit </option>
                @foreach(['pcs', 'kg', 'ltr', 'mtr', 'pcs', 'kg', 'gm', 'ltr', 'mtr', 'sqft', 'box', 'set'] as $unit)
                    <option value="{{ $unit }}" {{ request('unit') == $unit ? 'selected' : '' }}>
                        {{ strtoupper($unit) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="id" {{ request('sort') == 'id' ? 'selected' : '' }}>Sort by ID</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Sort by Name</option>
                <option value="rate" {{ request('sort') == 'rate' ? 'selected' : '' }}>Sort by Rate</option>
                <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Sort by Date</option>
            </select>
        </div>

        <div class="col-md-auto">
            <button type="submit" class="btn btn-success">
                <i class="fa fa-filter"></i> Apply
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fa fa-rotate-left"></i> Reset
            </a>
        </div>
    </form>

    {{-- Products Table --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">#</th>
                    <th>Name</th>
                    <th>HSN/SAC</th>
                    <th>Unit</th>
                    <th class="text-end">Rate (₹)</th>
                    <th class="text-end">CGST %</th>
                    <th class="text-end">SGST %</th>
                    <th class="text-end">IGST %</th>
                    <th class="text-end">Rate w/ Tax (₹)</th>
                    <th>Seller</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            @if(!empty($product->description))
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
                        <td>{{ $product->seller->name ?? '—' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                  class="d-inline-block"
                                  onsubmit="return confirm('Are you sure to delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($products, 'links'))
        <div class="mt-3">
            {{ $products->links() }}
        </div>
    @endif

    {{-- Back Button --}}
    <div class="mt-3">
        <a href="{{ route('sellers.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back to Sellers
        </a>
    </div>

</div>
@endsection
