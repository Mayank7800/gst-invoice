@extends('layouts.app')
@section('title', 'Add Courier Details ')
@section('page_title', 'Add Courier Details ')
@section('content')

    <div class="page-wrapper">
        <div class="form-container">

            <form action="{{ route('courier_details.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required>
                </div>

                <div class="form-group" id="contact-number" >
                    <label for="contact_number">Mobile No. </label>
                    <input type="number" name="contact_number" id="contact_number" class="form-control" placeholder="Enter Mobile Number">
                </div>

                <div class="form-group">
                    <label for="courier_type">Courier</label>
                    <select name="courier_type" id="courier_type" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <option value="Proffessional">Proffessional</option>
                        <option value="Trackon">Trackon</option>
                        <option value="Speedpost">Speedpost</option>
                    </select>
                </div>

                <div class="form-group" id="track-no">
                    <label for="track_no">Track Number</label>
                    <input type="text" name="track_no" id="track_no" class="form-control"  placeholder="Enter Track Number">
                </div>

                <div class="form-group" id="item">
                    <label for="item">Item</label>
                    <input type="text" name="item" id="item" class="form-control" placeholder="Enter Item ">
                </div>
                <div class="form-group" id="courier_address">
                    <label for="courier_address">courier_address</label>
                    <input type="text" name="courier_address" id="courier_address" class="form-control" placeholder="Enter Address For Courier  ">
                </div>

                <button type="submit" class="btn-submit">Save Details</button>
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
