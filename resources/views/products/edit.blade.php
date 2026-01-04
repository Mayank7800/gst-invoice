@extends('layouts.app')
@section('title', 'Edit Product')
@section('page_title', 'Edit Product')
@section('content')
<div class="container mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Product</h2>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i> Back to Products
        </a>
    </div>

    {{-- Edit Product Card --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit: {{ $product->name }}</h5>
        </div>
        <div class="card-body">

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Please fix the errors below:
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Seller --}}
                <div class="mb-3">
                    <label for="seller_id" class="form-label">Seller <span class="text-danger">*</span></label>
                    <select name="seller_id" id="seller_id" class="form-select" required>
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}" {{ old('seller_id', $product->seller_id) == $seller->id ? 'selected' : '' }}>
                                {{ $seller->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Basic Info --}}
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control"
                                   value="{{ old('name', $product->name) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hsn_sac" class="form-label">HSN/SAC Code</label>
                            <input type="text" name="hsn_sac" id="hsn_sac" class="form-control"
                                   value="{{ old('hsn_sac', $product->hsn_sac) }}">
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"
                              placeholder="Detailed product description">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Unit & Rate --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                        <select name="unit" id="unit" class="form-select" required>
                            @foreach(['pcs'=>'Pieces','kg'=>'Kilogram','gm'=>'Gram','ltr'=>'Liter','mtr'=>'Meter','sqft'=>'Square Feet','box'=>'Box','set'=>'Set'] as $key=>$label)
                                <option value="{{ $key }}" {{ old('unit', $product->unit) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="rate" class="form-label">Rate (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="rate" id="rate" class="form-control" step="0.01" min="0"
                               value="{{ old('rate', $product->rate) }}" required>
                    </div>
                </div>

                {{-- Tax Information Card --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">Tax Information</h6>
                    </div>
                    <div class="card-body">

                        <div class="row g-3 text-center mb-3">
                            <div class="col-md-4">
                                <label for="cgst_rate" class="form-label">CGST (%)</label>
                                <input type="number" name="cgst_rate" id="cgst_rate" class="form-control"
                                       step="0.01" min="0" max="100" value="{{ old('cgst_rate', $product->cgst_rate) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="sgst_rate" class="form-label">SGST (%)</label>
                                <input type="number" name="sgst_rate" id="sgst_rate" class="form-control"
                                       step="0.01" min="0" max="100" value="{{ old('sgst_rate', $product->sgst_rate) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="igst_rate" class="form-label">IGST (%)</label>
                                <input type="number" name="igst_rate" id="igst_rate" class="form-control"
                                       step="0.01" min="0" max="100" value="{{ old('igst_rate', $product->igst_rate) }}">
                            </div>
                        </div>

                        <div class="alert alert-info mb-3">
                            <strong>Note:</strong> For intra-state sales use CGST + SGST. For inter-state use IGST only.
                        </div>

                        <div class="row g-3 text-center">
                            <div class="col-md-6">
                                <label class="form-label">Total Tax Rate (%)</label>
                                <input type="text" id="total_tax_rate" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rate with Tax (₹)</label>
                                <input type="text" id="rate_with_tax" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save me-1"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS Tax Calculator --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rate = document.getElementById('rate');
    const cgst = document.getElementById('cgst_rate');
    const sgst = document.getElementById('sgst_rate');
    const igst = document.getElementById('igst_rate');
    const totalTax = document.getElementById('total_tax_rate');
    const rateWithTax = document.getElementById('rate_with_tax');

    function calculate() {
        const r = parseFloat(rate?.value) || 0;
        const c = parseFloat(cgst?.value) || 0;
        const s = parseFloat(sgst?.value) || 0;
        const i = parseFloat(igst?.value) || 0;

        totalTax.value = (c + s + i).toFixed(2) + '%';
        rateWithTax.value = '₹' + (r * (1 + (c + s + i)/100)).toFixed(2);
    }

    [rate, cgst, sgst, igst].forEach(input => {
        input?.addEventListener('input', () => {
            if (input === igst && parseFloat(igst.value) > 0) { cgst.value = sgst.value = 0; }
            if ((input === cgst || input === sgst) && (parseFloat(cgst.value) > 0 || parseFloat(sgst.value) > 0)) { igst.value = 0; }
            calculate();
        });
    });

    calculate();
});
</script>
@endsection
