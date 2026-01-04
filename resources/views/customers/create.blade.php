@extends('layouts.app')
@section('title', 'Create Customer')
@section('page_title', 'Create Customer')
@section('content')
<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-2">Add New Customer</h2>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm rounded-3 border-0">
        <div class="card-body">

            <!-- Validation Errors -->
            @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('customers.store') }}" method="POST">
                @csrf

                <!-- Personal Info -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control form-control-lg" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="contact_no" class="form-label">Contact Number</label>
                        <input type="text" name="contact_no" id="contact_no" class="form-control form-control-lg" value="{{ old('contact_no') }}">
                    </div>
                </div>

                <!-- Address Section -->
                <div class="mb-3">
                    <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                    <textarea name="address" id="address" rows="3" class="form-control form-control-lg" required>{{ old('address') }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="city" class="form-label">City</label>
                        <input type="text" name="city" id="city" class="form-control form-control-lg" value="{{ old('city') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="state" class="form-label">State</label>
                        <input type="text" name="state" id="state" class="form-control form-control-lg" value="{{ old('state') }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="state_code" class="form-label">State Code</label>
                        <input type="text" name="state_code" id="state_code" class="form-control form-control-lg" placeholder="e.g., 07" value="{{ old('state_code') }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="pincode" class="form-label">Pincode</label>
                        <input type="text" name="pincode" id="pincode" class="form-control form-control-lg" value="{{ old('pincode') }}">
                    </div>
                </div>

                <!-- GST & Email -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="gstin" class="form-label">GSTIN</label>
                        <input type="text" name="gstin" id="gstin" class="form-control form-control-lg" placeholder="e.g., 27AAACH7409R1ZZ" value="{{ old('gstin') }}">
                        <div class="form-text">Leave blank if not GST registered</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg" value="{{ old('email') }}">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-save"></i> Save Customer
                    </button>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // GSTIN uppercase
    const gstinInput = document.getElementById('gstin');
    gstinInput.addEventListener('input', () => gstinInput.value = gstinInput.value.toUpperCase());

    // Pincode numeric only
    const pincodeInput = document.getElementById('pincode');
    pincodeInput.addEventListener('input', () => {
        pincodeInput.value = pincodeInput.value.replace(/\D/g, '').substring(0, 6);
    });

    // State code numeric only
    const stateCodeInput = document.getElementById('state_code');
    stateCodeInput.addEventListener('input', () => {
        stateCodeInput.value = stateCodeInput.value.replace(/\D/g, '').substring(0, 2);
    });
});
</script>
@endsection
