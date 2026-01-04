@extends('layouts.app')
@section('title', 'Edit Seller')
@section('page_title', 'Edit Seller')
@section('content')
    <div class="container mt-4"> <h2>Edit Seller</h2>
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sellers.update', $seller->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Company Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $seller->name) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_no" class="form-control" value="{{ old('contact_no', $seller->contact_no) }}">
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label class="form-label">Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="3" required>{{ old('address', $seller->address) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $seller->city) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" value="{{ old('state', $seller->state) }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">State Code</label>
                        <input type="text" name="state_code" class="form-control" value="{{ old('state_code', $seller->state_code) }}" maxlength="2">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $seller->pincode) }}" maxlength="6">
                    </div>
                </div>
            </div>

            <!-- Legal -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">GSTIN <span class="text-danger">*</span></label>
                        <input type="text" name="gstin" class="form-control" value="{{ old('gstin', $seller->gstin) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_no" class="form-control" value="{{ old('pan_no', $seller->pan_no) }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">CIN <span class="text-danger">*</span></label>
                        <input type="text" name="cin" class="form-control" value="{{ old('cin', $seller->cin) }}" required>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $seller->email) }}">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('sellers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const upperFields = ['gstin', 'pan_no', 'cin']; 
                upperFields.forEach(id => { 
                    const el = document.querySelector(`[name=\"${id}\"]`); 
                    if (el) { 
                        el.addEventListener('input', function() {
                            this.value = this.value.toUpperCase(); 
                        }); 
                    } 
                }); 
                const pincode = document.querySelector('[name=\"pincode\"]'); 
                if (pincode) { 
                    pincode.addEventListener('input', function() {
                        this.value = this.value.replace(/\\D/g, '').slice(0, 6); 
                    });
                }
                const stateCode = document.querySelector('[name=\"state_code\"]');
                if (stateCode) {
                    stateCode.addEventListener('input', function() {
                        this.value = this.value.replace(/\\D/g, '').slice(0, 2); 
                    }); 
                } 
            }); 
        </script>
    @endpush
@endsection