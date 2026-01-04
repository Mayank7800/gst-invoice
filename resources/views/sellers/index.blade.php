@extends('layouts.app')
@section('title', ' Seller')
@section('page_title', ' Seller')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Sellers</h2>
            <a href="{{ route('sellers.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Add Seller </a> 
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>City</th>             {{-- New column --}}
                        <th>State</th>            {{-- New column --}}
                        <th>GSTIN</th>
                        <th>Contact No</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sellers as $seller)
                        <tr>
                            <td>{{ $seller->id }}</td>
                            <td>{{ $seller->name }}</td>
                            <td>{{ $seller->city ?? '—' }}</td>
                            <td>
                                @if($seller->state)
                                    {{ $seller->state }} ({{ $seller->state_code }})
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $seller->gstin }}</td>
                            <td>{{ $seller->contact_no ?? '—' }}</td>
                            <td>{{ $seller->email ?? '—' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('sellers.show', $seller) }}"
                                class="btn btn-info btn-sm" title="View">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="{{ route('sellers.edit', $seller) }}"
                                class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('sellers.destroy', $seller) }}" method="POST"
                                    class="d-inline-block"
                                    onsubmit="return confirm('Are you sure you want to delete this seller?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No sellers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        {{-- Pagination --}}
        @if(method_exists($sellers, 'links'))
            <div class="mt-3">
                {{ $sellers->links() }}
            </div>
        @endif
    </div>
@endsection