@extends('layouts.app')
@section('title', 'Edit Customer')
@section('page_title', 'Edit Customer')
@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="card shadow-sm rounded-lg">
                <div class="card-header bg-white border-bottom">
                    <h4 class="mb-0">Edit Customer</h4>
                </div>
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger rounded-lg">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="contact_no" class="form-control" value="{{ old('contact_no', $customer->contact_no) }}">
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-3 mt-3">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3" required>{{ old('address', $customer->address) }}</textarea>
                        </div>

                        <!-- Location -->
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $customer->city) }}">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state', $customer->state) }}">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">State Code</label>
                                <input type="text" name="state_code" class="form-control" value="{{ old('state_code', $customer->state_code) }}" maxlength="2">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $customer->pincode) }}" maxlength="6">
                            </div>
                        </div>

                        <!-- GST & Email -->
                        <div class="row g-3 mt-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label">GSTIN</label>
                                <input type="text" name="gstin" class="form-control" placeholder="Optional, e.g., 27AAACH7409R1ZZ" value="{{ old('gstin', $customer->gstin) }}">
                                <div class="form-text">Leave blank if the customer is not GST registered.</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() { 
    // Auto-uppercase GSTIN
    const gstin = document.querySelector('[name="gstin"]'); 
    if (gstin) { 
        gstin.addEventListener('input', function() { 
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g,''); 
        }); 
    } 

    // Numeric-only Pincode
    const pincode = document.querySelector('[name="pincode"]');
    if (pincode) { 
        pincode.addEventListener('input', function() { 
            this.value = this.value.replace(/\D/g, '').slice(0,6); 
        }); 
    } 

    // Numeric-only State Code
    const stateCode = document.querySelector('[name="state_code"]'); 
    if (stateCode) { 
        stateCode.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0,2); 
        }); 
    } 
}); 
</script>
@endpush
@endsection
