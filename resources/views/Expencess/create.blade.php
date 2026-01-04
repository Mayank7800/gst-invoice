@extends('layouts.app')

@section('title', 'Add Expencess')
@section('page_title', 'Add Expencess')

@section('content')
    <div class="page-wrapper">
        <div class="form-container">
            <h2>Add New Expencess</h2>

            <form action="{{ route('expencess.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="naration_date">Date</label>
                    <input type="date" name="naration_date" id="naration_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                
                <div class="form-group">
                    <label for="naration">Naration</label>
                    <input type="text" name="naration" id="naration" class="form-control" placeholder="Enter naration" required>
                </div>
                
                <div class="form-group">
                    <label for="amt_type">Amount Type</label>
                    <select name="amt_type" id="amt_type" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <option value="credit">Credit Amount</option>
                        <option value="debit">Debit Amount</option>
                    </select>
                </div>

                <div class="form-group" id="credit-field" style="display:none;">
                    <label for="credit_amt">Credit Amount</label>
                    <input type="number" name="credit_amt" id="credit_amt" class="form-control" step="0.01" placeholder="Enter credit amount">
                </div>

                <div class="form-group" id="debit-field" style="display:none;">
                    <label for="debit_amt">Debit Amount</label>
                    <input type="number" name="debit_amt" id="debit_amt" class="form-control" step="0.01" placeholder="Enter debit amount">
                </div>

                <button type="submit" class="btn-submit">Save Expencess</button>
            </form>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .page-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 0;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .form-container {
            background: #fff;
            padding: 30px 40px;
            width: 60%;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: border-color 0.2s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            outline: none;
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn-submit:hover {
            background: #0056b3;
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amtType = document.getElementById('amt_type');
            const creditField = document.getElementById('credit-field');
            const debitField = document.getElementById('debit-field');
            const creditInput = document.getElementById('credit_amt');
            const debitInput = document.getElementById('debit_amt');
            const form = document.querySelector('form');

            // Function to handle field visibility and reset
            function toggleFields() {
                if (amtType.value === 'credit') {
                    creditField.style.display = 'block';
                    debitField.style.display = 'none';
                    debitInput.value = '0.00';
                } else if (amtType.value === 'debit') {
                    debitField.style.display = 'block';
                    creditField.style.display = 'none';
                    creditInput.value = '0.00';
                } else {
                    creditField.style.display = 'none';
                    debitField.style.display = 'none';
                    creditInput.value = '0.00';
                    debitInput.value = '0.00';
                }
            }

            // Listen to dropdown change
            amtType.addEventListener('change', toggleFields);

            // Ensure values are correctly set before form submission
            form.addEventListener('submit', function() {
                if (amtType.value === 'credit') {
                    // Ensure debit is 0.00 if credit is selected
                    debitInput.value = '0.00';
                } else if (amtType.value === 'debit') {
                    // Ensure credit is 0.00 if debit is selected
                    creditInput.value = '0.00';
                } else {
                    // If nothing selected, both should be 0.00
                    creditInput.value = '0.00';
                    debitInput.value = '0.00';
                }
            });
        });
    </script>
@endsection
