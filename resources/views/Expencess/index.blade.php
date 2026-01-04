@extends('layouts.app')
@section('title', 'Expenses')
@section('page_title', 'Expenses')

@section('content')
<div class="page-wrapper">

    <div class="actions">
        <a href="{{ route('data.download', ['type' => 'expencess']) }}" class="btn btn-success">
            <i class="fa fa-file-excel"></i> Download Expenses
        </a>
        <a href="{{ route('expencess.create') }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Expense
        </a>
    </div>

    <div class="table-container">
        {{-- <h1 class="table-title">Office Expenses (Dr / Cr Details)</h1> --}}
        <table class="table">
            <thead>
                <tr>
                    <th>S. No.</th>
                    <th>Date</th>
                    <th>Naration</th>
                    <th>Credit <br> Amount</th>
                    <th>Debit <br> Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expencess as $expence)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $expence->naration_date }}</td>
                        <td>{{ $expence->naration }}</td>
                        <td>{{ $expence->credit_amt }}</td>
                        <td>{{ $expence->debit_amt}}</td>
                         <td>
                            <a href="{{ route('expencess.edit', $expence->id) }}" class="btn btn-sm btn-primary">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <th colspan="3" style="text-align:center;">Total Expencess</th>
                    <td>{{ number_format($calculation['total_credit'], 2) }}</td>
                    <td>{{ number_format($calculation['total_debit'], 2) }}</td>
                    <td rowspan="2"></td>
                </tr>
                
                <tr>
                    <td></td>
                    <th style="text-align:center;">Status</th>
                    <td><strong>{{ $calculation['status'] }}</strong></td>
                    <th style="text-align:center;">Difference</th>
                    <td><strong>{{ number_format($calculation['difference'], 2) }}</strong></td>
                </tr>
               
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
    text-align: end;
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

/* Set Column Widths */
table.table th:nth-child(1), table.table td:nth-child(1) { width: 50px; }   /* S. No. */
table.table th:nth-child(2), table.table td:nth-child(2) { width: 120px; }  /* Date */
table.table th:nth-child(3), table.table td:nth-child(3) { width: 400px; }  /* Naration */
table.table th:nth-child(4), table.table td:nth-child(4) { width: 250px; }  /* Credit */
table.table th:nth-child(5), table.table td:nth-child(5) { width: 120px; }  /* Debit */
table.table th:nth-child(6), table.table td:nth-child(6) { width: 100px; }  /* Debit */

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
