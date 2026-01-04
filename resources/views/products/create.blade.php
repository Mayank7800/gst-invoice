@extends('layouts.app')
@section('title', 'Create Product')
@section('page_title', 'Create Product')
@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Add New Product</h4>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="form-group mb-3">
                                <label for="seller_id">Seller</label>
                                <select name="seller_id" id="seller_id" class="form-control">
                                    <option value=""> select</option>
                                    @foreach($sellers as $seller)
                                        <option value="{{ $seller->id }}"
                                            {{ old('seller_id', optional($selectedSeller)->id) == $seller->id ? 'selected' : '' }}>
                                            {{ $seller->name }}
                                        </option>

                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Detailed product description">{{ old('description') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="hsn_sac" class="form-label">HSN/SAC Code</label>
                                    <input type="text" name="hsn_sac" id="hsn_sac" class="form-control" placeholder="e.g., 8517" value="{{ old('hsn_sac') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                                    <select name="unit" id="unit" class="form-control" required>
                                        <option value="">Select Unit</option>
                                        <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                                        <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                        <option value="gm" {{ old('unit') == 'gm' ? 'selected' : '' }}>Gram (gm)</option>
                                        <option value="ltr" {{ old('unit') == 'ltr' ? 'selected' : '' }}>Liter (ltr)</option>
                                        <option value="mtr" {{ old('unit') == 'mtr' ? 'selected' : '' }}>Meter (mtr)</option>
                                        <option value="sqft" {{ old('unit') == 'sqft' ? 'selected' : '' }}>Square Feet (sqft)</option>
                                        <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box</option>
                                        <option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>Set</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="rate" class="form-label">Rate (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="rate" id="rate" class="form-control" step="0.01" min="0" value="{{ old('rate') }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Tax Information -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Tax Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="cgst_rate" class="form-label">CGST Rate (%) <span class="text-danger">*</span></label>
                                            <input type="number" name="cgst_rate" id="cgst_rate" class="form-control" step="0.01" min="0" max="100" value="{{ old('cgst_rate', 0) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="sgst_rate" class="form-label">SGST Rate (%) <span class="text-danger">*</span></label>
                                            <input type="number" name="sgst_rate" id="sgst_rate" class="form-control" step="0.01" min="0" max="100" value="{{ old('sgst_rate', 0) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="igst_rate" class="form-label">IGST Rate (%) <span class="text-danger">*</span></label>
                                            <input type="number" name="igst_rate" id="igst_rate" class="form-control" step="0.01" min="0" max="100" value="{{ old('igst_rate', 0) }}" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <strong>Note:</strong> For intra-state sales, use CGST + SGST. For inter-state sales, use IGST only.
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Total Tax Rate (%)</label>
                                            <input type="text" id="total_tax_rate" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Rate with Tax (₹)</label>
                                            <input type="text" id="rate_with_tax" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Save Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rateInput = document.getElementById('rate');
        const cgstInput = document.getElementById('cgst_rate');
        const sgstInput = document.getElementById('sgst_rate');
        const igstInput = document.getElementById('igst_rate');
        const totalTaxRateInput = document.getElementById('total_tax_rate');
        const rateWithTaxInput = document.getElementById('rate_with_tax');

        function calculateTaxes() {
            const rate = parseFloat(rateInput.value) || 0;
            const cgst = parseFloat(cgstInput.value) || 0;
            const sgst = parseFloat(sgstInput.value) || 0;
            const igst = parseFloat(igstInput.value) || 0;
            
            const totalTaxRate = cgst + sgst + igst;
            const rateWithTax = rate * (1 + (totalTaxRate / 100));
            
            totalTaxRateInput.value = totalTaxRate.toFixed(2) + '%';
            rateWithTaxInput.value = '₹' + rateWithTax.toFixed(2);
        }

        // Add event listeners for tax calculation
        [rateInput, cgstInput, sgstInput, igstInput].forEach(input => {
            input.addEventListener('input', calculateTaxes);
        });

        // Initial calculation
        calculateTaxes();

        // Tax type toggle logic
        cgstInput.addEventListener('input', function() {
            if (parseFloat(this.value) > 0 || parseFloat(sgstInput.value) > 0) {
                igstInput.value = 0;
            }
        });

        sgstInput.addEventListener('input', function() {
            if (parseFloat(this.value) > 0 || parseFloat(cgstInput.value) > 0) {
                igstInput.value = 0;
            }
        });

        igstInput.addEventListener('input', function() {
            if (parseFloat(this.value) > 0) {
                cgstInput.value = 0;
                sgstInput.value = 0;
            }
        });
    });
</script>
@endsection