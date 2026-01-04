@extends('layouts.app')
@section('title', 'Courier Detail')
@section('page_title', 'Courier Detail')
@section('content')

<div class="page-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Field</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Date</td>
                <td>{{ $courier->date }}</td>
            </tr>
            <tr>
                <td>Name</td>
                <td>{{ $courier->name }}</td>
            </tr>
            <tr>
                <td>Mobile No.</td>
                <td>{{ $courier->contact_number }}</td>
            </tr>
            <tr>
                <td>Courier</td>
                <td>{{ $courier->courier_type }}</td>
            </tr>
            <tr>
                <td>Track Number</td>
                <td>{{ $courier->track_no }}</td>
            </tr>
            <tr>
                <td>Item</td>
                <td>{{ $courier->item }}</td>
            </tr>
            <tr>
                <td>Address</td>
                <td>{{ $courier->courier_address }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <a href="{{ route('courier_details.index') }}" class="btn btn-primary">Back to List</a>
        <a href="{{ route('courier_details.edit', $courier->id) }}" class="btn btn-warning">Edit</a>
    </div>
</div>

@endsection

@section('styles')
<style>
.page-wrapper {
    padding: 30px 10px;
    background: #f8f9fa;
    display: flex;
    flex-direction: column;
    align-items: center;
}

table.table {
    width: 100%;
    max-width: 700px;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 16px;
}

table.table th, table.table td {
    padding: 8px 12px;
    border: 1px solid #ccc;
    text-align: left;
}

table.table th {
    background-color: #007bff;
    color: white;
}

table.table tbody tr:nth-child(even) {
    background-color: #f2f2f2;
}

table.table tbody tr:hover {
    background-color: #dbefff;
}

.btn {
    padding: 10px 16px;
    margin-right: 10px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
}

.btn-primary { background: #007bff; }
.btn-warning { background: #ffc107; color: #000; }
</style>
@endsection
