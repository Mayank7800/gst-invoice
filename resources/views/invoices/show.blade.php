@extends('layouts.app')
@section('title', 'Inovice Details')
@section('page_title', 'Inovice Details')
@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-file-invoice me-2"></i>Invoice Details - {{ $invoice->invoice_no }}
            </h4>
            <div>
                <a href="{{ route('invoices.index') }}" class="btn btn-light btn-sm me-2">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
                <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-warning btn-sm me-2">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
                <a href="{{ route('invoices.template', $invoice->id) }}" target="_blank" class="btn btn-success btn-sm">
                    <i class="fas fa-print me-1"></i>Print Template
                </a>
            </div>
        </div>

        <div class="card-body bg-light">
            {{-- BASIC INFO --}}
            <h5 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <tr>
                        <th>Invoice No</th>
                        <td>{{ $invoice->invoice_no }}</td>
                        <th>Invoice Date</th>
                        <td>{{ $invoice->invoice_date }}</td>
                    </tr>
                    <tr>
                        <th>Seller</th>
                        <td>{{ $invoice->seller->name }}</td>
                        <th>Customer</th>
                        <td>{{ $invoice->customer->name }}</td>
                    </tr>
                    <tr>
                        <th>IRN</th>
                        <td>{{ $invoice->irn ?? '-' }}</td>
                        <th>Ack No</th>
                        <td>{{ $invoice->ack_no ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Ack Date</th>
                        <td>{{ $invoice->ack_date ?? '-' }}</td>
                        <th>Consignee</th>
                        <td>{{ $invoice->consignee ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            {{-- ITEMS --}}
            <h5 class="text-primary mt-5 mb-3"><i class="fas fa-boxes me-2"></i>Invoice Items</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Sr.</th>
                            <th>Description</th>
                            <th>HSN/SAC</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Rate</th>
                            <th>Taxable Value</th>
                            <th>CGST %</th>
                            <th>CGST Amt</th>
                            <th>SGST %</th>
                            <th>SGST Amt</th>
                            <th>IGST %</th>
                            <th>IGST Amt</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->hsn_sac }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->unit }}</td>
                            <td>₹{{ number_format($item->rate, 2) }}</td>
                            <td>₹{{ number_format($item->taxable_value, 2) }}</td>
                            <td>{{ $item->cgst_rate }}%</td>
                            <td>₹{{ number_format($item->cgst_amount, 2) }}</td>
                            <td>{{ $item->sgst_rate }}%</td>
                            <td>₹{{ number_format($item->sgst_amount, 2) }}</td>
                            <td>{{ $item->igst_rate }}%</td>
                            <td>₹{{ number_format($item->igst_amount, 2) }}</td>
                            <td class="fw-bold">₹{{ number_format($item->total_amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- TOTALS --}}
            <h5 class="text-primary mt-5 mb-3"><i class="fas fa-calculator me-2"></i>Totals</h5>
            <div class="table-responsive">
                <table class="table table-bordered w-auto">
                    <tr>
                        <th>Subtotal</th>
                        <td>₹{{ number_format($invoice->subtotal, 2) }}</td>
                        <th>Total Tax</th>
                        <td>₹{{ number_format($invoice->total_tax_amount, 2) }}</td>
                        <th>Total Amount</th>
                        <td class="fw-bold text-success">₹{{ number_format($invoice->total_invoice_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Amount in Words</th>
                        <td colspan="5">{{ $invoice->amount_in_words }}</td>
                    </tr>
                    <tr>
                        <th>Tax Amount in Words</th>
                        <td colspan="5">{{ $invoice->tax_amount_words }}</td>
                    </tr>
                </table>
            </div>

            {{-- ADDITIONAL DETAILS --}}
            <h5 class="text-primary mt-5 mb-3"><i class="fas fa-file-alt me-2"></i>Additional Details</h5>
            <div class="bg-white p-3 rounded shadow-sm">
                <p><strong>Remarks:</strong> {{ $invoice->remarks ?? '-' }}</p>
                <p><strong>Declaration:</strong> {{ $invoice->declaration ?? '-' }}</p>
                <p><strong>Authorized Signatory:</strong> {{ $invoice->authorized_signatory ?? '-' }}</p>
                <p><strong>Footer Note:</strong> {{ $invoice->footer_note ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
