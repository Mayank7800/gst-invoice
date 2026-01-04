@extends('layouts.app')

@section('title', 'View Expencess')
@section('page_title', 'View Expencess')

@section('content')
<div class="page-wrapper">
    <div class="details-container">
        <h2>Expencess Details</h2>

        <table class="details-table">
            <tbody>
                <tr>
                    <th>Date</th>
                    <td>{{ $expencess->naration_date }}</td>
                </tr>
                <tr>
                    <th>Naration</th>
                    <td>{{ $expencess->naration }}</td>
                </tr>
                <tr>
                    <th>Amount Type</th>
                    <td>{{ ucfirst($expencess->amt_type) }}</td>
                </tr>
                <tr>
                    <th>Credit Amount</th>
                    <td>{{ number_format($expencess->credit_amt, 2) }}</td>
                </tr>
                <tr>
                    <th>Debit Amount</th>
                    <td>{{ number_format($expencess->debit_amt, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('expencess.index') }}" class="btn-back">Back</a>
        <a href="{{ route('expencess.edit', $expencess->id) }}" class="btn-back">Edit</a>

    </div>
</div>
@endsection

@section('styles')
<style>
.page-wrapper {
    padding: 40px 20px;
    background: #f8f9fa;
    min-height: 100vh;
    display: flex;
    justify-content: center;
}

.details-container {
    background: #fff;
    padding: 30px 40px;
    width: 60%;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.details-container h2 {
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
    color: #333;
}

.details-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.details-table th,
.details-table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}

.details-table th {
    background-color: #007bff;
    color: #fff;
    width: 30%;
}

.details-table td {
    background-color: #f9f9f9;
    color: #555;
}

.details-table tr:nth-child(even) td {
    background-color: #f2f2f2;
}

.btn-back {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.2s ease;
}

.btn-back:hover {
    background-color: #0056b3;
}
</style>
@endsection
