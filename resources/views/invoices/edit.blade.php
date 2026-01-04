@extends('layouts.app')
@section('title', 'Edit Inovice')
@section('page_title', 'Edit Inovice')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Invoice - {{ $invoice->invoice_no }}</h4>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to List
                        </a>
                    </div>

                    <div class="card-body">
                        <form id="invoiceForm" action="{{ route('invoices.update', $invoice->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row mb-4">
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label for="irn" class="form-label">IRN</label>
                                        <input type="text" class="form-control" id="irn" name="irn" readonly value="{{ old('irn', $invoice->irn) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="ack_no" class="form-label">ACK No</label>
                                        <input type="text" class="form-control" id="ack_no" name="ack_no" readonly value="{{ old('ack_no', $invoice->ack_no) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="ack_date" class="form-label">ACK Date</label>
                                        <input type="datetime-local" class="form-control" id="ack_date" name="ack_date" readonly value="{{ old('ack_date', $invoice->ack_date ? date('Y-m-d\TH:i', strtotime($invoice->ack_date)) : '') }}">
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="invoice_no" class="form-label">Invoice Number *</label>
                                    <input type="text" class="form-control" id="invoice_no" name="invoice_no"
                                        value="{{ old('invoice_no', $invoice->invoice_no) }}" required>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="invoice_date" class="form-label">Invoice Date *</label>
                                    <input type="date" class="form-control" id="invoice_date" name="invoice_date"
                                        value="{{ old('invoice_date', $invoice->invoice_date) }}" required>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="seller_id" class="form-label">Seller *</label>
                                    <select class="form-select" id="seller_id" name="seller_id" required>
                                        <option value="">Select Seller</option>
                                        @foreach($sellers as $seller)
                                            <option value="{{ $seller->id }}" {{ $seller->id == old('seller_id', $invoice->seller_id) ? 'selected' : '' }}>
                                                {{ $seller->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="customer_id" class="form-label">Customer/Buyer *</label>
                                    <select class="form-select" id="customer_id" name="customer_id" required>
                                        <option value="">Select Customer</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" 
                                                data-address="{{ $customer->address }}, {{ $customer->city }}, {{ $customer->state }} - {{ $customer->pincode }}"
                                                {{ $customer->id == old('customer_id', $invoice->customer_id) ? 'selected' : '' }}>
                                                {{ $customer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="buyer_order_no" class="form-label">Buyer Order Number</label>
                                    <input type="text" class="form-control" id="buyer_order_no" name="buyer_order_no" value="{{ old('buyer_order_no', $invoice->buyer_order_no) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="buyer_order_date" class="form-label">Buyer Order Date</label>
                                    <input type="date" class="form-control" id="buyer_order_date" name="buyer_order_date" value="{{ old('buyer_order_date', $invoice->buyer_order_date) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="payment_terms" class="form-label">Payment Terms</label>
                                    <input type="text" class="form-control" id="payment_terms" name="payment_terms" value="{{ old('payment_terms', $invoice->payment_terms) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="delivery_note" class="form-label">Delivery Note</label>
                                    <input type="text" class="form-control" id="delivery_note" name="delivery_note" value="{{ old('delivery_note', $invoice->delivery_note) }}">
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="reference_no" class="form-label">Reference Number</label>
                                    <input type="text" class="form-control" id="reference_no" name="reference_no" value="{{ old('reference_no', $invoice->reference_no) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="reference_date" class="form-label">Reference Date</label>
                                    <input type="date" class="form-control" id="reference_date" name="reference_date" value="{{ old('reference_date', $invoice->reference_date) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="dispatch_doc_no" class="form-label">Dispatch Document No</label>
                                    <input type="text" class="form-control" id="dispatch_doc_no" name="dispatch_doc_no" value="{{ old('dispatch_doc_no', $invoice->dispatch_doc_no) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="delivery_note_date" class="form-label">Delivery Note Date</label>
                                    <input type="date" class="form-control" id="delivery_note_date" name="delivery_note_date" value="{{ old('delivery_note_date', $invoice->delivery_note_date) }}">
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="dispatched_through" class="form-label">Dispatched Through</label>
                                    <input type="text" class="form-control" id="dispatched_through" name="dispatched_through" value="{{ old('dispatched_through', $invoice->dispatched_through) }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="destination" class="form-label">Destination</label>
                                    <input type="text" class="form-control" id="destination" name="destination" value="{{ old('destination', $invoice->destination) }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="terms_of_delivery" class="form-label">Terms of Delivery</label>
                                    <textarea class="form-control" id="terms_of_delivery" name="terms_of_delivery" rows="2">{{ old('terms_of_delivery', $invoice->terms_of_delivery) }}</textarea>
                                </div>
                            </div>
                            <div class="card mt-4 shadow-sm">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Invoice Items</h5>
                                    <button type="button" class="btn btn-primary btn-sm" id="addItemBtn">
                                        <i class="fas fa-plus me-1"></i>Add Item
                                    </button>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped mb-0" id="itemsTable">
                                            <thead class="table-dark text-center">
                                                <tr>
                                                    <th>Sr.</th>
                                                    <th>Product / Description *</th>
                                                    <th>HSN/SAC *</th>
                                                    <th>Qty *</th>
                                                    <th>Unit *</th>
                                                    <th>Rate *</th>
                                                    <th>Taxable Value</th>
                                                    <th>CGST %</th>
                                                    <th>CGST Amt</th>
                                                    <th>SGST %</th>
                                                    <th>SGST Amt</th>
                                                    <th>IGST %</th>
                                                    <th>IGST Amt</th>
                                                    <th>Total</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="itemsTableBody">
                                                @foreach(old('items', $invoice->items) as $index => $item)
                                                    <tr data-item="{{ $index + 1 }}" class="text-center">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <input type="hidden" name="items[{{ $index + 1 }}][product_id]" class="product-id" value="{{ $item['product_id'] ?? $item->product_id ?? '' }}">
                                                            <input type="text" class="form-control product-description" name="items[{{ $index + 1 }}][description]" required value="{{ old('items.' . $index . '.description', $item['description'] ?? $item->description ?? '') }}">
                                                            <div class="product-suggestions" style="position: relative; z-index: 1000;"></div>
                                                        </td>
                                                        <td><input type="text" class="form-control hsn-sac" name="items[{{ $index + 1 }}][hsn_sac]" required value="{{ old('items.' . $index . '.hsn_sac', $item['hsn_sac'] ?? $item->hsn_sac ?? '') }}"></td>
                                                        <td><input type="number" class="form-control quantity" name="items[{{ $index + 1 }}][quantity]" step="0.01" min="0.01" required value="{{ old('items.' . $index . '.quantity', $item['quantity'] ?? $item->quantity ?? '') }}"></td>
                                                        <td><input type="text" class="form-control unit" name="items[{{ $index + 1 }}][unit]" required value="{{ old('items.' . $index . '.unit', $item['unit'] ?? $item->unit ?? 'pcs') }}"></td>
                                                        <td><input type="number" class="form-control rate" name="items[{{ $index + 1 }}][rate]" step="0.01" min="0" required value="{{ old('items.' . $index . '.rate', $item['rate'] ?? $item->rate ?? '') }}"></td>
                                                        <td><input type="number" class="form-control taxable-value" name="items[{{ $index + 1 }}][taxable_value]" step="0.01" readonly value="{{ old('items.' . $index . '.taxable_value', $item['taxable_value'] ?? $item->taxable_value ?? '') }}"></td>
                                                        <td><input type="number" class="form-control cgst-rate" name="items[{{ $index + 1 }}][cgst_rate]" step="0.01" min="0" max="100" value="{{ old('items.' . $index . '.cgst_rate', $item['cgst_rate'] ?? $item->cgst_rate ?? 0) }}"></td>
                                                        <td><input type="number" class="form-control cgst-amount" name="items[{{ $index + 1 }}][cgst_amount]" step="0.01" readonly value="{{ old('items.' . $index . '.cgst_amount', $item['cgst_amount'] ?? $item->cgst_amount ?? 0) }}"></td>
                                                        <td><input type="number" class="form-control sgst-rate" name="items[{{ $index + 1 }}][sgst_rate]" step="0.01" min="0" max="100" value="{{ old('items.' . $index . '.sgst_rate', $item['sgst_rate'] ?? $item->sgst_rate ?? 0) }}"></td>
                                                        <td><input type="number" class="form-control sgst-amount" name="items[{{ $index + 1 }}][sgst_amount]" step="0.01" readonly value="{{ old('items.' . $index . '.sgst_amount', $item['sgst_amount'] ?? $item->sgst_amount ?? 0) }}"></td>
                                                        <td><input type="number" class="form-control igst-rate" name="items[{{ $index + 1 }}][igst_rate]" step="0.01" min="0" max="100" value="{{ old('items.' . $index . '.igst_rate', $item['igst_rate'] ?? $item->igst_rate ?? 0) }}"></td>
                                                        <td><input type="number" class="form-control igst-amount" name="items[{{ $index + 1 }}][igst_amount]" step="0.01" readonly value="{{ old('items.' . $index . '.igst_amount', $item['igst_amount'] ?? $item->igst_amount ?? 0) }}"></td>
                                                        <td><input type="number" class="form-control total-amount" name="items[{{ $index + 1 }}][total_amount]" step="0.01" readonly value="{{ old('items.' . $index . '.total_amount', $item['total_amount'] ?? $item->total_amount ?? 0) }}"></td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm removeItemBtn"><i class="fas fa-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-8">
                                    <label for="amount_in_words" class="form-label">Amount in Words</label>
                                    <textarea class="form-control" id="amount_in_words" name="amount_in_words" rows="2" readonly>{{ old('amount_in_words', $invoice->amount_in_words) }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <table class="table table-sm table-bordered">
                                        <tr>
                                            <td>Subtotal</td>
                                            <td class="text-end">₹ <span id="subtotal">{{ $invoice->subtotal ?? '0.00' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Total Tax</td>
                                            <td class="text-end">₹ <span id="total_tax">{{ $invoice->total_tax ?? '0.00' }}</span></td>
                                        </tr>
                                        <tr class="table-dark">
                                            <td>Total Amount</td>
                                            <td class="text-end">₹ <span id="total_amount">{{ $invoice->total_amount ?? '0.00' }}</span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea class="form-control" id="remarks" name="remarks" rows="2">{{ old('remarks', $invoice->remarks) }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="declaration" class="form-label">Declaration</label>
                                    <textarea class="form-control" id="declaration" name="declaration" rows="2">{{ old('declaration', $invoice->declaration) }}</textarea>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-1"></i> Update Invoice
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        let itemCounter = {{ count(old('items', $invoice->items)) }};

        document.getElementById('addItemBtn').addEventListener('click', function() {
            itemCounter++;
        });

        document.addEventListener('click', function(e) {
            if(e.target.closest('.removeItemBtn')){
                e.target.closest('tr').remove();
                calculateTotals();
            }
        });
        function calculateTotals() {
            let subtotal = 0, totalTax = 0, totalAmount = 0;
            document.querySelectorAll('#itemsTableBody tr').forEach(tr => {
                let qty = parseFloat(tr.querySelector('.quantity').value) || 0;
                let rate = parseFloat(tr.querySelector('.rate').value) || 0;
                let taxable = qty * rate;
                tr.querySelector('.taxable-value').value = taxable.toFixed(2);
                let cgstRate = parseFloat(tr.querySelector('.cgst-rate').value) || 0;
                let sgstRate = parseFloat(tr.querySelector('.sgst-rate').value) || 0;
                let igstRate = parseFloat(tr.querySelector('.igst-rate').value) || 0;
                let cgstAmt = taxable * cgstRate / 100;
                let sgstAmt = taxable * sgstRate / 100;
                let igstAmt = taxable * igstRate / 100;
                tr.querySelector('.cgst-amount').value = cgstAmt.toFixed(2);
                tr.querySelector('.sgst-amount').value = sgstAmt.toFixed(2);
                tr.querySelector('.igst-amount').value = igstAmt.toFixed(2);
                let total = taxable + cgstAmt + sgstAmt + igstAmt;
                tr.querySelector('.total-amount').value = total.toFixed(2);
                subtotal += taxable;
                totalTax += cgstAmt + sgstAmt + igstAmt;
                totalAmount += total;
            });
            document.getElementById('subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('total_tax').innerText = totalTax.toFixed(2);
            document.getElementById('total_amount').innerText = totalAmount.toFixed(2);
            document.getElementById('amount_in_words').value = numberToWords(totalAmount);
        }
        function numberToWords(amount) {
            return amount.toFixed(2) + " Rupees Only";
        }
        document.addEventListener('input', function(e) {
            if(e.target.closest('.quantity, .rate, .cgst-rate, .sgst-rate, .igst-rate')){
                calculateTotals();
            }
        });
        calculateTotals();
    </script>
    @endpush
@endsection
