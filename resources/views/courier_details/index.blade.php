@extends('layouts.app')
@section('title', 'Courier/Item Details')
@section('page_title', 'Courier/Item Details')

@section('content')
<div class="page-wrapper">

    <div class="actions">
        <a href="{{ route('data.download', ['type' => 'couriers']) }}" class="btn btn-success">
            <i class="fa fa-file-excel"></i> Download Couriers
        </a>
        <a href="{{ route('courier_details.create') }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add New Courier
        </a>
    </div>

    <div class="table-container">
        {{-- <h1 class="table-title">Courier / Item Details</h1> --}}
        <table class="table">
            <thead>
                <tr>
                    <th>S. No.</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Mobile No.</th>
                    <th>Courier</th>
                    <th>Track No.</th>
                    <th>Item</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($couriers as $courier)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $courier->date }}</td>
                        <td>{{ $courier->name }}</td>
                        <td>{{ $courier->contact_number }}</td>
                        <td>{{ $courier->courier_type }}</td>
                        <td>{{ $courier->track_no }}</td>
                        <td>{{ $courier->item }}</td>
                        <td>{{ $courier->courier_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection

@section('styles')
<style>
/* Page Wrapper */
.page-wrapper {
    padding: 30px 15px;
    background: #f4f6f9;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Action Buttons */
.actions {
    width: 100%;
    max-width: 1000px;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-bottom: 20px;
}

.actions .btn {
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: 500;
}

/* Table Container */
.table-container {
    width: 100%;
    max-width: 1000px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    overflow-x: auto;
    padding: 20px;
}

/* Table Title */
.table-title {
    text-align: center;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #007bff;
}

/* Table Styling */
table.table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 16px;
}

table.table thead th {
    background-color: #007bff;
    color: white;
    font-weight: 600;
    padding: 10px 8px;
    text-align: center;
    border: 1px solid #dee2e6;
    white-space: nowrap;
}

table.table tbody td {
    padding: 8px 10px;
    text-align: center;
    border: 1px solid #dee2e6;
    color: #495057;
    white-space: nowrap;
}

table.table tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}

table.table tbody tr:hover {
    background-color: #e2f0ff;
    transition: background-color 0.3s;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    table.table {
        font-size: 14px;
    }

    .actions {
        flex-direction: column;
        align-items: stretch;
    }

    .actions .btn {
        justify-content: center;
    }

    .table-title {
        font-size: 20px;
    }
}
</style>
@endsection
