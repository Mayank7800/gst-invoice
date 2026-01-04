<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GST Invoice - {{ $invoice->invoice_no }}</title>
<style>
    * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background: #f5f5f5; margin: 0; padding: 20px; display: flex; justify-content: center; }
    p { margin: 0 0 0 15px; }
    h1 { text-align: center; margin: 5px 0 15px; }

    .main-wrapper {
        background: white;
        width: 90%;
        max-width: 950px;
        padding: 25px;
        border: 1px solid #000;
        box-shadow: 0 0 10px rgba(0,0,0,0.08);
    }
    .main-box{
        display: flex;
        justify-content: space-between;
    }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 6px 8px; font-size: 14px; vertical-align: top; border: 1px solid #000; }
    th { background: #f8f8f8; font-weight: 600; }

    .header-table td { font-size: 14px; border: none; }
    .header-table tr td:first-child { width: 130px; font-weight: bold; }
    .header-table td.qr { text-align: center; width: 150px; border: none; }
    .header-table img { width: 120px; height: 100px; border: 1px solid #ccc; }

    .section-2 { display: flex; flex-wrap: wrap; border-top: 1px solid #000; border-bottom: 1px solid #000; margin-top: 10px; }
    .section-2 .left, .section-2 .right { flex: 1; min-width: 300px; padding: 5px; box-sizing: border-box; }
    .info-block { border: 1px solid #000; background: #fafafa; padding: 5px 8px; margin-bottom: 6px; }
    .info-block h4 { margin: 0 0 3px; text-transform: uppercase; font-size: 14px; text-decoration: underline; }

    .items-table table, .tax-table table { margin-top: 10px; border: 1px solid #000; }
    .items-table th, .items-table td, .tax-table th, .tax-table td { text-align: center; }
    .items-table td:nth-child(2) { text-align: left; }
    .items-table tbody tr:nth-child(even) { background: #f9f9f9; }

    .section-5 { display: flex; flex-wrap: wrap; justify-content: space-between; margin-top: 15px; gap: 15px; }
    .section-5 .dec, .section-5 .sign { flex: 1; font-size: 14px; border: 1px solid #000; padding: 8px; }
    .section-5 .sign { text-align: center; }
    .section-5 .sign .sign-p { margin: 0 5px 40px 0; text-align: right; }

    .footer { margin-top: 10px; text-align: center; font-size: 13px; color: #555; }

    /* ✅ Responsive adjustments */
    @media (max-width: 768px) {
        body { padding: 10px; }
        .main-wrapper { width: 100%; padding: 15px; }

        h1 { font-size: 20px; margin-bottom: 10px; }

        th, td { font-size: 12px; padding: 4px; }

        .header-table td.qr { width: 100%; display: block; text-align: center; margin-top: 10px; }
        .header-table img { width: 100px; height: 100px; }

        .section-2 { flex-direction: column; }
        .section-2 .left, .section-2 .right { width: 100%; min-width: auto; }

        /* ✅ Make tables scrollable horizontally on small devices */
        .items-table, .tax-table { overflow-x: auto; }
        .items-table table, .tax-table table { min-width: 700px; display: block; }

        .section-5 { flex-direction: column; }
        .section-5 .sign .sign-p { margin-bottom: 20px; }

        .footer p { font-size: 12px; }
    }

    /* Print optimization remains */
    @media print {
        body { background: none; padding: 0; }
        .main-wrapper { box-shadow: none; border: 1px solid #000; width: 100%; }
        .info-block { background: none; }
        .items-table, .tax-table { overflow: visible; }
    }
</style>
</head>
<body>
<div class="main-wrapper">
    <!-- Header -->
    <h1>GST INVOICE</h1>
    <div class="main-box">
        <div class="box">
            <table class="header-table">
                <tr>
                    <td>IRN</td>
                    <td>: {{ $invoice->irn ?? '-' }}</td>
                    {{-- <td class="qr" rowspan="3">
                        {!! QrCode::size(120)->generate(request()->fullUrl()) !!}
                    </td> --}}
                </tr>
                <tr>
                    <td>Ack No</td>
                    <td>: {{ $invoice->ack_no ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Ack Date</td>
                    <td>: {{ $invoice->ack_date ? \Carbon\Carbon::parse($invoice->ack_date)->format('d-M-Y') : '-' }}</td>
                </tr>
            </table>
        </div>
        <div class="box">
            {!! QrCode::size(120)->generate(request()->fullUrl()) !!}
        </div>
    </div>

    <div class="wrap">
        <!-- Seller/Buyer Info -->
        <div class="box section-2">
            <div class="left">
                <div class="info-block">
                    <p><strong>{{ $invoice->seller->name }}</strong></p>
                    <p>{{ $invoice->seller->address }}</p>
                    <p>{{ $invoice->seller->city }} - {{ $invoice->seller->pincode }}</p>
                    <p>GSTIN/UIN: {{ $invoice->seller->gstin }}</p>
                    <p>STATE Name: {{ $invoice->seller->state }}, CODE: {{ $invoice->seller->state_code ?? $invoice->seller->statecode ?? '-' }}</p>
                    <p>CIN: {{ $invoice->seller->cin }}</p>
                    <p>CONTACT: {{ $invoice->seller->contact_no ?? $invoice->seller->contactno ?? '-' }}</p>
                    <p>E-MAIL: {{ $invoice->seller->email }}</p>
                </div>

                @if($invoice->consignee)
                <div class="info-block">
                    <h4>Consignee (Ship To)</h4>
                    <p>{{ $invoice->consignee }}</p>
                </div>
                @endif

                <div class="info-block">
                    <h4>Buyer (Bill To)</h4>
                    <p>{{ $invoice->customer->name }}</p>
                    <p>{{ $invoice->customer->address }}</p>
                    <p>{{ $invoice->customer->city }} - {{ $invoice->customer->pincode }}</p>
                    <p>GSTIN: {{ $invoice->customer->gstin ?? '-' }}</p>
                </div>
            </div>

            <div class="right">
                <table>
                    <tr><th>Invoice No.</th><th>Dated</th></tr>
                    <tr><td>{{ $invoice->invoice_no }}</td><td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-M-Y') }}</td></tr>

                    <tr><th>Delivery Note</th><th>Mode/Terms of Payment</th></tr>
                    <tr><td>{{ $invoice->delivery_note ?? '-' }}</td><td>{{ $invoice->payment_terms ?? '-' }}</td></tr>

                    <tr><th>Reference No. & Date</th><th>Other References</th></tr>
                    <tr><td>{{ $invoice->reference_no ?? '-' }} / {{ $invoice->reference_date ? \Carbon\Carbon::parse($invoice->reference_date)->format('d-M-Y') : '-' }}</td>
                        <td>{{ $invoice->other_reference ?? '-' }}</td></tr>

                    <tr><th>Buyer's Order No.</th><th>Dated</th></tr>
                    <tr><td>{{ $invoice->buyer_order_no ?? '-' }}</td>
                        <td>{{ $invoice->buyer_order_date ? \Carbon\Carbon::parse($invoice->buyer_order_date)->format('d-M-Y') : '-' }}</td></tr>

                    <tr><th>Dispatch Doc No.</th><th>Delivery Note Date</th></tr>
                    <tr><td>{{ $invoice->dispatch_doc_no ?? '-' }}</td>
                        <td>{{ $invoice->delivery_note_date ? \Carbon\Carbon::parse($invoice->delivery_note_date)->format('d-M-Y') : '-' }}</td></tr>

                    <tr><th>Dispatched through</th><th>Destination</th></tr>
                    <tr><td>{{ $invoice->dispatched_through ?? '-' }}</td><td>{{ $invoice->destination ?? '-' }}</td></tr>
                    <tr><td colspan="3"><strong>Terms of Delivery:</strong> <br>{{ $invoice->terms_of_delivery ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <!-- Items Table -->
        <div class="box items-table">
            <table>
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Description of Goods</th>
                        <th>HSN/SAC</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Unit</th>
                        <th>Taxable Value</th>
                        <th>Total Amount</th>
                    </tr>
                    
                </thead>
                <tbody>
                    @foreach($invoice->items as $index => $item)
                        <tr>
                            <td rowspan="2">{{ $index + 1 }}</td>
                            <td >{{ $item->description }}</td>
                            <td rowspan="2">{{ $item->hsn_sac }}</td>
                            <td rowspan="2">{{ $item->quantity }}</td>
                            <td rowspan="2">{{ number_format($item->rate, 2) }}</td>
                            <td rowspan="2">{{ $item->unit }}</td>
                            <td rowspan="2">{{ number_format($item->taxable_value, 2) }}</td>
                            <td>{{ number_format($item->total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td>CGST @ {{ number_format($item->cgst_rate, 2) }}%<br>SGST @ {{ number_format($item->sgst_rate, 2) }}%</td>
                            <td>{{ number_format($item->cgst_amount, 2) }} <br> {{ number_format($item->sgst_amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Totals</strong></td>
                        <td>{{ number_format($invoice->subtotal, 2) }}</td>
                        <td>-</td>                        
                        <td>-</td>                        
                        <td>{{ number_format($invoice->total_invoice_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
            <p>Amount Chargeable (in Words):<strong>{{ $invoice->amount_in_words ?? 'Not calculated' }}</strong></p>
        </div>

        <!-- Tax Summary Table -->
        <div class="box tax-table">
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">HSN/SAC</th>
                        <th rowspan="2">Taxable Value</th>
                        <th colspan="2">CGST</th>
                        <th colspan="2">SGST/UTGST</th>
                        <th rowspan="2">Total Tax Amount</th>
                    </tr>
                    <tr>
                        <th>Rate</th><th>Amount</th><th>Rate</th><th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->taxSummaries as $tax)
                        <tr>
                            <td>{{ $tax->hsn_sac }}</td>
                            <td>{{ number_format($tax->taxable_value, 2) }}</td>
                            <td>{{ $tax->cgst_rate }}%</td>
                            <td>{{ number_format($tax->cgst_amount, 2) }}</td>
                            <td>{{ $tax->sgst_rate }}%</td>
                            <td>{{ number_format($tax->sgst_amount, 2) }}</td>
                            <td>{{ number_format($tax->total_tax_amount, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td><strong>{{ number_format($invoice->subtotal, 2) }}</strong></td>
                        <td>-</td>
                        <td><strong>{{ number_format($invoice->taxSummaries->sum('cgst_amount'), 2) }}</strong></td>
                        <td>-</td>
                        <td><strong>{{ number_format($invoice->taxSummaries->sum('sgst_amount'), 2) }}</strong></td>
                        <td><strong>{{ number_format($invoice->total_tax_amount, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer & Declaration -->
        <div class="box">
            <p>Tax Amount (in Words):<strong> {{ $invoice->tax_amount_words ?? 'Not calculated' }}</strong></p>
            <p>Remarks: {{ $invoice->remarks ?? '-' }}</p>
            <p>Company's PAN: <strong>{{ $invoice->seller->pan_no ?? $invoice->seller->panno ?? '-' }}</strong></p>
            <div class="section-5">
                <div class="dec"> 
                    <p><strong>Declaration:</strong><br>{{ $invoice->declaration ?? 'We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.' }}</p>
                </div>
                <div class="sign">
                    <p class="sign-p">for {{ $invoice->seller->name }}</p>
                    <p>{{ $invoice->authorized_signatory ?? 'Authorized Signatory' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>SUBJECT TO {{ strtoupper($invoice->seller->state) }} JURISDICTION</p>
        <p>{{ $invoice->footer_note ?? 'This is a Computer Generated Invoice' }}</p>
    </div>
</div>
</body>
</html>
