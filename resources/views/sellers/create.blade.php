@extends('layouts.app')
@section('title', 'Create Seller')
@section('page_title', 'Create Seller')
@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-9">
            {{-- <div class="card"> --}}
                <div class="card-header">
                    <h4 class="mb-0">Add New Seller</h4>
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

                    <form action="{{ route('sellers.store') }}" method="POST">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contact_no" class="form-label">Contact Number</label>
                                    <input type="text" name="contact_no" id="contact_no" class="form-control" value="{{ old('contact_no') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" name="state" id="state" class="form-control" value="{{ old('state') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="state_code" class="form-label">State Code</label>
                                    <input type="text" name="state_code" id="state_code" class="form-control" placeholder="e.g., 07" value="{{ old('state_code') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pincode" class="form-label">Pincode</label>
                                    <input type="text" name="pincode" id="pincode" class="form-control" value="{{ old('pincode') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Legal Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gstin" class="form-label">GSTIN <span class="text-danger">*</span></label>
                                    <input type="text" name="gstin" id="gstin" class="form-control" placeholder="e.g., 27AAACH7409R1ZZ" value="{{ old('gstin') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pan_no" class="form-label">PAN Number</label>
                                    <input type="text" name="pan_no" id="pan_no" class="form-control" placeholder="e.g., AAACH7409R" value="{{ old('pan_no') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="cin" class="form-label">CIN <span class="text-danger">*</span></label>
                            <input type="text" name="cin" id="cin" class="form-control" placeholder="e.g., U74140DL2010PTC201235" value="{{ old('cin') }}" required>
                        </div>

                        <!-- Contact Information -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('sellers.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Save Seller
                            </button>
                        </div>
                    </form>
                </div>
            {{-- </div> --}}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-format GSTIN input
    const gstinInput = document.getElementById('gstin');
    gstinInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Auto-format PAN input
    const panInput = document.getElementById('pan_no');
    panInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Auto-format CIN input
    const cinInput = document.getElementById('cin');
    cinInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Validate pincode (only numbers)
    const pincodeInput = document.getElementById('pincode');
    pincodeInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length > 6) {
            this.value = this.value.substring(0, 6);
        }
    });

    // Validate state code (only numbers)
    const stateCodeInput = document.getElementById('state_code');
    stateCodeInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
        if (this.value.length > 2) {
            this.value = this.value.substring(0, 2);
        }
    });
});
</script>
@endsection