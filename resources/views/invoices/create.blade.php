@extends('layouts.app')
@section('title', 'Create Invoice ')
@section('page_title', 'Create Invoice ')
@section('content')
    <div class="container-fluid invoice-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Create New Invoice</h4>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to List
                        </a>
                    </div>

                    <div class="card-body">
                        <form id="invoiceForm" action="{{ route('invoices.store') }}" method="POST">
                            @csrf
                            <!-- Invoice Basic Information -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="invoice_no" class="form-label">Invoice Number *</label>
                                    <input type="text" class="form-control" id="invoice_no" name="invoice_no" 
                                        value="{{ $nextInvoiceNo }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="invoice_date" class="form-label">Invoice Date *</label>
                                    <input type="date" class="form-control" id="invoice_date" name="invoice_date" 
                                        value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="seller_id" class="form-label">Seller *</label>
                                    <select class="form-select" id="seller_id" name="seller_id" required>
                                        <option value="">Select Seller</option>
                                        @foreach($sellers as $seller)
                                            <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="customer_id" class="form-label">Customer/Buyer *</label>
                                    <select class="form-select" id="customer_id" name="customer_id" required>
                                        <option value="">Select Customer</option>
                                        @foreach($customers as $customer)
                                        
                                            <option value="{{ $customer->id }}" 
                                                    data-address="{{ $customer->address }}, {{ $customer->city }}, {{ $customer->state }} - {{ $customer->pincode }}">
                                                {{ $customer->name }}
                                            </option>
                                             
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Consignee and Order Details -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="same_as_customer" checked>
                                        <label class="form-check-label" for="same_as_customer">
                                            Consignee same as customer address
                                        </label>
                                    </div>
                                    <label for="consignee" class="form-label">Consignee Address</label>
                                    <textarea class="form-control" id="consignee" name="consignee" rows="3" 
                                            placeholder="Will auto-fill when customer is selected"></textarea>
                                </div>
                                <div class="col-md-3">
                                    <label for="buyer_order_no" class="form-label">Buyer Order Number</label>
                                    <input type="text" class="form-control" id="buyer_order_no" name="buyer_order_no">
                                </div>
                                <div class="col-md-3">
                                    <label for="buyer_order_date" class="form-label">Buyer Order Date</label>
                                    <input type="date" class="form-control" id="buyer_order_date" name="buyer_order_date">
                                </div>
                            </div>

                            <!-- Additional Invoice Details -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="payment_terms" class="form-label">Payment Terms</label>
                                    <input type="text" class="form-control" id="payment_terms" name="payment_terms" 
                                        placeholder="e.g. 30 Days, Cash">
                                </div>
                                <div class="col-md-3">
                                    <label for="delivery_note" class="form-label">Delivery Note</label>
                                    <input type="text" class="form-control" id="delivery_note" name="delivery_note">
                                </div>
                                <div class="col-md-3">
                                    <label for="reference_no" class="form-label">Reference Number</label>
                                    <input type="text" class="form-control" id="reference_no" name="reference_no">
                                </div>
                                <div class="col-md-3">
                                    <label for="reference_date" class="form-label">Reference Date</label>
                                    <input type="date" class="form-control" id="reference_date" name="reference_date">
                                </div>
                            </div>

                            <!-- Dispatch Details -->
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <label for="dispatch_doc_no" class="form-label">Dispatch Document No</label>
                                    <input type="text" class="form-control" id="dispatch_doc_no" name="dispatch_doc_no">
                                </div>
                                <div class="col-md-3">
                                    <label for="delivery_note_date" class="form-label">Delivery Note Date</label>
                                    <input type="date" class="form-control" id="delivery_note_date" name="delivery_note_date">
                                </div>
                                <div class="col-md-3">
                                    <label for="dispatched_through" class="form-label">Dispatched Through</label>
                                    <input type="text" class="form-control" id="dispatched_through" name="dispatched_through" 
                                        placeholder="Courier/Transport">
                                </div>
                                <div class="col-md-3">
                                    <label for="destination" class="form-label">Destination</label>
                                    <input type="text" class="form-control" id="destination" name="destination">
                                </div>
                            </div>

                            <!-- Terms of Delivery -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <label for="terms_of_delivery" class="form-label">Terms of Delivery</label>
                                    <textarea class="form-control" id="terms_of_delivery" name="terms_of_delivery" rows="2" 
                                            placeholder="Delivery terms and conditions"></textarea>
                                </div>
                            </div>

                            <!-- Invoice Items Section -->
                            <div class="card mt-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Invoice Items</h5>
                                    <button type="button" class="btn btn-primary btn-sm" id="addItemBtn">
                                        <i class="fas fa-plus me-1"></i>Add Item
                                    </button>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="itemsTable">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Sr.</th>
                                                    <th>Product/Description *</th>
                                                    <th>HSN/SAC *</th>
                                                    <th>Qty *</th>
                                                    <th>Unit *</th>
                                                    <th>Rate *</th>
                                                    <th>Taxable Value</th>
                                                    <th>CGST%</th>
                                                    <th>CGST Amount</th>
                                                    <th>SGST%</th>
                                                    <th>SGST Amount</th>
                                                    <th>IGST%</th>
                                                    <th>IGST Amount</th>
                                                    <th>Total</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="itemsTableBody">
                                                <!-- Dynamic rows will be added here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Invoice Totals -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Invoice Totals</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label for="amount_in_words" class="form-label">Amount in Words</label>
                                                    <textarea class="form-control" id="amount_in_words" name="amount_in_words" 
                                                            rows="2" readonly></textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="tax_amount_words" class="form-label">Tax Amount in Words</label>
                                                    <textarea class="form-control" id="tax_amount_words" name="tax_amount_words" 
                                                            rows="2" readonly></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <table class="table table-sm">
                                                <tr>
                                                    <td><strong>Subtotal:</strong></td>
                                                    <td class="text-end">₹ <span id="subtotal">0.00</span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Tax:</strong></td>
                                                    <td class="text-end">₹ <span id="total_tax">0.00</span></td>
                                                </tr>
                                                <tr class="table-dark">
                                                    <td><strong>Total Amount:</strong></td>
                                                    <td class="text-end"><strong>₹ <span id="total_amount">0.00</span></strong></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Details -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea class="form-control" id="remarks" name="remarks" rows="3" 
                                            placeholder="Additional remarks"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="declaration" class="form-label">Declaration</label>
                                    <textarea class="form-control" id="declaration" name="declaration" rows="3">We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.</textarea>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label for="authorized_signatory" class="form-label">Authorized Signatory</label>
                                    <input type="text" class="form-control" id="authorized_signatory" name="authorized_signatory" 
                                        placeholder="Name of authorized person">
                                </div>
                                <div class="col-md-6">
                                    <label for="footer_note" class="form-label">Footer Note</label>
                                    <textarea class="form-control" id="footer_note" name="footer_note" rows="2" 
                                            placeholder="Footer note for invoice"></textarea>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 text-end">
                                    <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">Cancel</button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-1"></i>Create Invoice
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Search Modal -->
    <div class="modal fade" id="productSearchModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Search Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-3" id="productSearchInput" 
                        placeholder="Type to search products by name or description...">
                    <div id="productSearchResults" class="list-group">
                        <!-- Search results will appear here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('styles')
    <style>
        .invoice-wrapper {
            overflow-x: auto;
            padding-bottom: 1rem;
        }
        .table th, .table td {
            vertical-align: middle;
            font-size: 0.85rem;
            white-space: nowrap;
        }
        .form-control, .form-select {
            font-size: 0.9rem;
        }
        table input.form-control, table select.form-select, table textarea.form-control, .unit {
            width: 100px;
            box-sizing: border-box;
        }
        table input[type="number"], .unit {
            width: 100px;
        }
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0; /* Ensures no extra space is left by the removed buttons */
        }
        .product-search-item {
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .product-search-item:hover {
            background-color: #f8f9fa;
        }
        .calculation-highlight {
            background-color: #e8f5e9;
            animation: highlight 1s ease-out;
        }
        @keyframes highlight {
            from { background-color: #4caf50; }
            to { background-color: #e8f5e9; }
        }

    </style>
@endsection

@section('scripts')
    <script>
        let itemCounter = 0;
        let products = [];

        $(document).ready(function() {            addItemRow();
            $('#customer_id').change(function() {
                const selectedOption = $(this).find(':selected');
                const address = selectedOption.data('address');

                if ($('#same_as_customer').is(':checked') && address) {
                    $('#consignee').val(address);
                }
            });
            $('#same_as_customer').change(function() {
                if ($(this).is(':checked')) {
                    const selectedOption = $('#customer_id').find(':selected');
                    const address = selectedOption.data('address');
                    if (address) {
                        $('#consignee').val(address);
                    }
                } else {
                    $('#consignee').val('');
                }
            });
            $('#seller_id').change(function() {
                const sellerId = $(this).val();
                if (sellerId) {
                    loadProducts(sellerId);
                } else {
                    products = [];
                }
            });
            $('#addItemBtn').click(function() {
                addItemRow();
            });
        });
        function loadProducts(sellerId) {
            $.ajax({
                url: `get-products/${sellerId}`,
                type: 'GET',
                success: function(data) {
                    products = data;
                },
                error: function() {
                    alert('Error loading products');
                }
            });
        }
        function addItemRow() {
            itemCounter++;
            const row = `
                <tr data-item="${itemCounter}">
                    <td class="text-center">${itemCounter}</td>
                    <td>
                        <input type="hidden" name="items[${itemCounter}][product_id]" class="product-id">
                        <input type="text" class="form-control product-description" name="items[${itemCounter}][description]" 
                            placeholder="Search or type description..." required>
                        <div class="product-suggestions" style="position: relative; z-index: 1000;"></div>
                    </td>
                    <td>
                        <input type="text" class="form-control hsn-sac" name="items[${itemCounter}][hsn_sac]" required>
                    </td>
                    <td>
                        <input type="number" class="form-control quantity" name="items[${itemCounter}][quantity]" 
                            step="0.01" min="0.01" required>
                    </td>
                    <td>
                        <input type="text" class="form-control unit" name="items[${itemCounter}][unit]" value="pcs" required>
                    </td>
                    <td>
                        <input type="number" class="form-control rate" name="items[${itemCounter}][rate]" 
                            step="0.01" min="0" required>
                    </td>
                    <td>
                        <input type="number" class="form-control taxable-value" name="items[${itemCounter}][taxable_value]" 
                            step="0.01" readonly>
                    </td>
                    <td>
                        <input type="number" class="form-control cgst-rate" name="items[${itemCounter}][cgst_rate]" 
                            step="0.01" min="0" max="100" value="0">
                    </td>
                    <td>
                        <input type="number" class="form-control cgst-amount" name="items[${itemCounter}][cgst_amount]" 
                            step="0.01" readonly>
                    </td>
                    <td>
                        <input type="number" class="form-control sgst-rate" name="items[${itemCounter}][sgst_rate]" 
                            step="0.01" min="0" max="100" value="0">
                    </td>
                    <td>
                        <input type="number" class="form-control sgst-amount" name="items[${itemCounter}][sgst_amount]" 
                            step="0.01" readonly>
                    </td>
                    <td>
                        <input type="number" class="form-control igst-rate" name="items[${itemCounter}][igst_rate]" 
                            step="0.01" min="0" max="100" value="0">
                    </td>
                    <td>
                        <input type="number" class="form-control igst-amount" name="items[${itemCounter}][igst_amount]" 
                            step="0.01" readonly>
                    </td>
                    <td>
                        <input type="number" class="form-control total-amount" name="items[${itemCounter}][total_amount]" 
                            step="0.01" readonly>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm remove-item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#itemsTableBody').append(row);
            attachItemEventHandlers(itemCounter);
        }
        function attachItemEventHandlers(counter) {
            const row = $(`tr[data-item="${counter}"]`);
            row.find('.product-description').on('input', function() {
                const query = $(this).val();
                const suggestions = row.find('.product-suggestions');

                if (query.length >= 2 && products.length > 0) {
                    const matches = products.filter(product => 
                        product.name.toLowerCase().includes(query.toLowerCase()) ||
                        product.description.toLowerCase().includes(query.toLowerCase())
                    );

                    if (matches.length > 0) {
                        let suggestionsHtml = '<div class="list-group position-absolute w-100 shadow">';
                        matches.slice(0, 5).forEach(product => {
                            suggestionsHtml += `
                                <div class="list-group-item list-group-item-action product-suggestion" 
                                    data-product='${JSON.stringify(product)}'>
                                    <strong>${product.name}</strong><br>
                                    <small>${product.description} - ₹${product.rate}</small>
                                </div>
                            `;
                        });
                        suggestionsHtml += '</div>';
                        suggestions.html(suggestionsHtml);
                        suggestions.show();
                    } else {
                        suggestions.hide();
                    }
                } else {
                    suggestions.hide();
                }
            });
            row.on('click', '.product-suggestion', function() {
                const product = $(this).data('product');
                fillProductData(row, product);
                row.find('.product-suggestions').hide();
            });
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.product-suggestions, .product-description').length) {
                    $('.product-suggestions').hide();
                }
            });
            row.find('.quantity, .rate, .cgst-rate, .sgst-rate, .igst-rate').on('input', function() {
                calculateItemTotal(row);
                calculateInvoiceTotals();
            });
            row.find('.remove-item').click(function() {
                if ($('#itemsTableBody tr').length > 1) {
                    row.remove();
                    calculateInvoiceTotals();
                    updateItemNumbers();
                } else {
                    alert('At least one item is required.');
                }
            });
        }
        function fillProductData(row, product) {
            row.find('.product-id').val(product.id);
            row.find('.product-description').val(product.name);
            row.find('.hsn-sac').val(product.hsn_sac);
            row.find('.unit').val(product.unit);
            row.find('.rate').val(product.rate);
            row.find('.cgst-rate').val(product.cgst_rate);
            row.find('.sgst-rate').val(product.sgst_rate);
            row.find('.igst-rate').val(product.igst_rate);
            if (row.find('.quantity').val()) {
                calculateItemTotal(row);
                calculateInvoiceTotals();
            }
        }
        function calculateItemTotal(row) {
            const quantity = parseFloat(row.find('.quantity').val()) || 0;
            const rate = parseFloat(row.find('.rate').val()) || 0;
            const cgstRate = parseFloat(row.find('.cgst-rate').val()) || 0;
            const sgstRate = parseFloat(row.find('.sgst-rate').val()) || 0;
            const igstRate = parseFloat(row.find('.igst-rate').val()) || 0;

            const taxableValue = quantity * rate;
            const cgstAmount = taxableValue * cgstRate / 100;
            const sgstAmount = taxableValue * sgstRate / 100;
            const igstAmount = taxableValue * igstRate / 100;
            const totalAmount = taxableValue + cgstAmount + sgstAmount + igstAmount;

            row.find('.taxable-value').val(taxableValue.toFixed(2)).addClass('calculation-highlight');
            row.find('.cgst-amount').val(cgstAmount.toFixed(2)).addClass('calculation-highlight');
            row.find('.sgst-amount').val(sgstAmount.toFixed(2)).addClass('calculation-highlight');
            row.find('.igst-amount').val(igstAmount.toFixed(2)).addClass('calculation-highlight');
            row.find('.total-amount').val(totalAmount.toFixed(2)).addClass('calculation-highlight');
            setTimeout(() => {
                row.find('.calculation-highlight').removeClass('calculation-highlight');
            }, 1000);
        }
        function calculateInvoiceTotals() {
            let subtotal = 0;
            let totalTax = 0;

            $('#itemsTableBody tr').each(function() {
                const taxableValue = parseFloat($(this).find('.taxable-value').val()) || 0;
                const cgstAmount = parseFloat($(this).find('.cgst-amount').val()) || 0;
                const sgstAmount = parseFloat($(this).find('.sgst-amount').val()) || 0;
                const igstAmount = parseFloat($(this).find('.igst-amount').val()) || 0;

                subtotal += taxableValue;
                totalTax += cgstAmount + sgstAmount + igstAmount;
            });

            const totalAmount = subtotal + totalTax;

            $('#subtotal').text(subtotal.toFixed(2));
            $('#total_tax').text(totalTax.toFixed(2));
            $('#total_amount').text(totalAmount.toFixed(2));
            convertAmountToWords(totalAmount, '#amount_in_words');
            convertAmountToWords(totalTax, '#tax_amount_words');
        }
        function updateItemNumbers() {
            $('#itemsTableBody tr').each(function(index) {
                $(this).find('td:first').text(index + 1);
            });
        }
        function convertAmountToWords(amount, targetElement) {
            if (amount === 0) {
                $(targetElement).val('Zero Only');
                return;
            }
            const words = {
                0: '', 1: 'One', 2: 'Two', 3: 'Three', 4: 'Four', 5: 'Five',
                6: 'Six', 7: 'Seven', 8: 'Eight', 9: 'Nine', 10: 'Ten',
                11: 'Eleven', 12: 'Twelve', 13: 'Thirteen', 14: 'Fourteen', 15: 'Fifteen',
                16: 'Sixteen', 17: 'Seventeen', 18: 'Eighteen', 19: 'Nineteen', 20: 'Twenty',
                30: 'Thirty', 40: 'Forty', 50: 'Fifty', 60: 'Sixty', 70: 'Seventy',
                80: 'Eighty', 90: 'Ninety'
            };

            function convertHundreds(num) {
                let result = '';
                const hundred = Math.floor(num / 100);
                const remainder = num % 100;

                if (hundred > 0) {
                    result += words[hundred] + ' Hundred ';
                }

                if (remainder > 0) {
                    if (remainder < 21) {
                        result += words[remainder];
                    } else {
                        const tens = Math.floor(remainder / 10) * 10;
                        const units = remainder % 10;
                        result += words[tens] + (units > 0 ? ' ' + words[units] : '');
                    }
                }

                return result.trim();
            }

            const num = Math.floor(amount);
            let result = '';

            const crore = Math.floor(num / 10000000);
            const lakh = Math.floor((num % 10000000) / 100000);
            const thousand = Math.floor((num % 100000) / 1000);
            const hundred = num % 1000;

            if (crore > 0) result += convertHundreds(crore) + ' Crore ';
            if (lakh > 0) result += convertHundreds(lakh) + ' Lakh ';
            if (thousand > 0) result += convertHundreds(thousand) + ' Thousand ';
            if (hundred > 0) result += convertHundreds(hundred);

            $(targetElement).val((result.trim() + ' Only').replace(/\s+/g, ' '));
        }
        $('#invoiceForm').on('submit', function(e) {
            let hasItems = false;

            $('#itemsTableBody tr').each(function() {
                const description = $(this).find('.product-description').val();
                const quantity = $(this).find('.quantity').val();
                const rate = $(this).find('.rate').val();

                if (description && quantity && rate) {
                    hasItems = true;
                }
            });

            if (!hasItems) {
                e.preventDefault();
                alert('Please add at least one complete item to the invoice.');
                return false;
            }
        });
    </script>
@endsection