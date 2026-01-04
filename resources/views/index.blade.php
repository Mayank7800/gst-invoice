@extends('layouts.app')
@section('title', 'Welcome Page')
@section('page_title', 'Welcome Page')

@section('content')
<div class="container text-center mt-5">

    {{-- Main Welcome Header --}}
    <h1 class="display-4">Welcome to GST Invoice App</h1>
    <p class="lead">Manage your invoices, sellers, and customers easily.</p>

    {{-- Guest Access Section --}}
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">

            {{-- Show success message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Check if guest session exists --}}
            @if(session()->has('guest_token') && session('guest_expires_at') > now()->timestamp)
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Welcome, {{ session('guest_name') }}!</h5>
                        <p>You have guest access until: {{ \Carbon\Carbon::createFromTimestamp(session('guest_expires_at'))->format('H:i:s') }}</p>
                        <a href="{{ route('guest.logout') }}" class="btn btn-danger"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                        <form id="logout-form" action="{{ route('guest.logout') }}" method="GET" class="d-none"></form>
                    </div>
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-header text-center">
                        <h4>Guest Access</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('guest.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="guest_name" class="form-label">Name</label>
                                <input type="text" name="guest_name" id="guest_name" class="form-control" value="{{ old('guest_name') }}" required>
                                @error('guest_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="guest_email" class="form-label">Email</label>
                                <input type="email" name="guest_email" id="guest_email" class="form-control" value="{{ old('guest_email') }}" required>
                                @error('guest_email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Get Guest Access</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- Feature Cards Section --}}
    <div class="row mt-5">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Invoices</h4>
                    <p class="card-text">Create, view, edit, and manage all your invoices with GST calculation.</p>
                    <a href="{{ route('invoices.index') }}" class="btn btn-primary">Go to Invoices</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Customers</h4>
                    <p class="card-text">Manage your customer details, GSTINs, and contact information.</p>
                    <a href="{{ route('customers.index') }}" class="btn btn-success">Go to Customers</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">Sellers</h4>
                    <p class="card-text">Manage seller profiles, GSTINs, and contact details.</p>
                    <a href="{{ route('sellers.index') }}" class="btn btn-warning text-white">Go to Sellers</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
