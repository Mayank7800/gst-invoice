@extends('layouts.app')

@section('title', 'Customers')
@section('page_title', 'Customers')

@section('content')
<div class="mb-6">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h5 class="mb-0">Customer List</h5>
        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Add Customer
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="card-soft bg-white p-4 rounded-lg shadow-sm">
        {{-- Filters --}}
        {{-- <div class="d-flex flex-wrap gap-2 mb-3">
            <input type="text" class="form-control form-control-sm w-auto flex-grow-1" placeholder="Search customers..." id="searchInput">
            <select class="form-select form-select-sm w-auto flex-grow-1" id="statusFilter">
                <option value="">All Status</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div> --}}

        {{-- Table --}}
        <div class="table-responsive overflow-x-auto">
            <table class="table align-middle table-hover table-striped">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>City</th>
                        <th>State</th>
                        <th>GSTIN</th>
                        <th>Contact No</th>
                        <th>Email</th>
                        <th class="text-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td class="text-truncate" style="max-width:150px;">{{ $customer->name }}</td>
                            <td>{{ $customer->city ?? '—' }}</td>
                            <td>
                                @if($customer->state)
                                    {{ $customer->state }} ({{ $customer->state_code }})
                                @else
                                    — 
                                @endif
                            </td>
                            <td class="text-truncate" style="max-width:150px;">{{ $customer->gstin ?? '—' }}</td>
                            <td>{{ $customer->contact_no ?? '—' }}</td>
                            <td class="text-truncate" style="max-width:200px;">{{ $customer->email ?? '—' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="btn btn-sm btn-warning mb-1" title="Edit">
                                   <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" 
                                      class="d-inline-block mb-1" 
                                      onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if(method_exists($customers, 'links'))
            <div class="mt-4 d-flex justify-content-end">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
