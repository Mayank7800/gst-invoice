<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\TaxSummary;
use App\Models\Seller;
use App\Models\Customer;
use App\Models\Product;

class InvoiceController extends Controller
{
    private function generateIrnAck($invoiceData)
    {
        // Simulated response from GST API
        $resData = [
            'Irn' => 'IRN1234567890',
            'AckNo' => 'ACK9876543210',
            'ack_date' => now()->toDateTimeString()
        ];

        return [
            'irn' => $resData['Irn'],
            'ack_no' => $resData['AckNo'],
            'ack_date' => $resData['ack_date'],
        ];
    }

    /**
     * Display a listing of invoices.
     */
    public function index()
    {
        $invoices = Invoice::with(['seller', 'customer'])
            ->orderBy('invoice_date', 'desc')->get();
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form to create a new invoice.
     */
    public function create()
    {
        $sellers = Seller::all();
        $customers = Customer::all();

        // Generate next invoice number
        $lastInvoice = Invoice::orderBy('id', 'desc')->first();
        $nextInvoiceNo = 'INV-' . str_pad(($lastInvoice ? $lastInvoice->id + 1 : 1), 4, '0', STR_PAD_LEFT);

        return view('invoices.create', compact('sellers', 'customers', 'nextInvoiceNo'));
    }

    /**
     * Get products by seller ID (AJAX endpoint)
     */
    public function getProductsBySeller($sellerId)
    {
        $products = Product::where('seller_id', $sellerId)
            ->select('id', 'name', 'description', 'hsn_sac', 'unit', 'rate', 'cgst_rate', 'sgst_rate', 'igst_rate')
            ->get();

        return response()->json($products);
    }

    /**
     * Search products by description (AJAX endpoint)
     */
    public function searchProducts(Request $request)
    {
        $query = $request->get('query');
        $sellerId = $request->get('seller_id');

        $products = Product::where('seller_id', $sellerId)
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', '%' . $query . '%')
                  ->orWhere('description', 'LIKE', '%' . $query . '%');
            })
            ->select('id', 'name', 'description', 'hsn_sac', 'unit', 'rate', 'cgst_rate', 'sgst_rate', 'igst_rate')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    /**
     * Convert number to words (for amount in words)
     */
    private function numberToWords($number)
    {
        $words = array(
            '0' => '', '1' => 'One', '2' => 'Two', '3' => 'Three', '4' => 'Four', '5' => 'Five',
            '6' => 'Six', '7' => 'Seven', '8' => 'Eight', '9' => 'Nine', '10' => 'Ten',
            '11' => 'Eleven', '12' => 'Twelve', '13' => 'Thirteen', '14' => 'Fourteen', '15' => 'Fifteen',
            '16' => 'Sixteen', '17' => 'Seventeen', '18' => 'Eighteen', '19' => 'Nineteen', '20' => 'Twenty',
            '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty', '60' => 'Sixty', '70' => 'Seventy',
            '80' => 'Eighty', '90' => 'Ninety'
        );

        if ($number == 0) return 'Zero';

        $crore = intval($number / 10000000);
        $number = $number % 10000000;
        $lakh = intval($number / 100000);
        $number = $number % 100000;
        $thousand = intval($number / 1000);
        $number = $number % 1000;
        $hundred = intval($number / 100);
        $number = $number % 100;

        $result = '';

        if ($crore > 0) {
            $result .= $this->convertHundreds($crore, $words) . ' Crore ';
        }
        if ($lakh > 0) {
            $result .= $this->convertHundreds($lakh, $words) . ' Lakh ';
        }
        if ($thousand > 0) {
            $result .= $this->convertHundreds($thousand, $words) . ' Thousand ';
        }
        if ($hundred > 0) {
            $result .= $this->convertHundreds($hundred, $words) . ' Hundred ';
        }
        if ($number > 0) {
            $result .= $this->convertTens($number, $words);
        }

        return trim($result) . ' Only';
    }

    private function convertHundreds($number, $words)
    {
        $result = '';
        $hundred = intval($number / 100);
        $remainder = $number % 100;

        if ($hundred > 0) {
            $result = $words[$hundred] . ' Hundred ';
        }
        if ($remainder > 0) {
            $result .= $this->convertTens($remainder, $words);
        }

        return trim($result);
    }

    private function convertTens($number, $words)
    {
        if ($number < 21) {
            return $words[$number];
        } else {
            $tens = intval($number / 10) * 10;
            $units = $number % 10;
            return $words[$tens] . ($units > 0 ? ' ' . $words[$units] : '');
        }
    }

    /**
     * Store a newly created invoice.
     */
    public function store(Request $request)
    {
        // Comprehensive validation
        $request->validate([
            'invoice_no' => 'required|string|max:50|unique:invoices,invoice_no',
            'invoice_date' => 'required|date',
            'seller_id' => 'required|exists:sellers,id',
            'customer_id' => 'required|exists:customers,id',
            'consignee' => 'nullable|string|max:255',
            'irn' => 'nullable|string|max:100',
            'ack_no' => 'nullable|string|max:50',
            'ack_date' => 'nullable|date',
            'delivery_note' => 'nullable|string|max:100',
            'payment_terms' => 'nullable|string|max:191',
            'reference_no' => 'nullable|string|max:100',
            'reference_date' => 'nullable|date',
            'other_reference' => 'nullable|string|max:200',
            'buyer_order_no' => 'nullable|string|max:100',
            'buyer_order_date' => 'nullable|date',
            'dispatch_doc_no' => 'nullable|string|max:100',
            'delivery_note_date' => 'nullable|date',
            'dispatched_through' => 'nullable|string|max:100',
            'destination' => 'nullable|string|max:200',
            'terms_of_delivery' => 'nullable|string',
            'remarks' => 'nullable|string',
            'authorized_signatory' => 'nullable|string|max:200',
            'footer_note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.description' => 'required|string|max:191',
            'items.*.hsn_sac' => 'required|string|max:50',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string|max:50',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.cgst_rate' => 'required|numeric|min:0|max:100',
            'items.*.sgst_rate' => 'required|numeric|min:0|max:100',
            'items.*.igst_rate' => 'required|numeric|min:0|max:100',
        ]);

        $items = $request->input('items');

        // Calculate totals
        $subtotal = 0;
        $total_tax = 0;

        foreach ($items as &$item) {
            $item['taxable_value'] = round($item['quantity'] * $item['rate'], 2);
            $item['cgst_amount'] = round($item['taxable_value'] * $item['cgst_rate'] / 100, 2);
            $item['sgst_amount'] = round($item['taxable_value'] * $item['sgst_rate'] / 100, 2);
            $item['igst_amount'] = round($item['taxable_value'] * $item['igst_rate'] / 100, 2);
            $item['total_amount'] = round($item['taxable_value'] + $item['cgst_amount'] + $item['sgst_amount'] + $item['igst_amount'], 2);

            $subtotal += $item['taxable_value'];
            $total_tax += $item['cgst_amount'] + $item['sgst_amount'] + $item['igst_amount'];
        }

        $total_invoice_amount = $subtotal + $total_tax;

        // Convert amounts to words
        $amount_in_words = $this->numberToWords($total_invoice_amount);
        $tax_amount_words = $this->numberToWords($total_tax);
        $irnData = $this->generateIrnAck([
            'invoice_no' => $request->invoice_no,
            'invoice_date' => $request->invoice_date,
        ], $items);
        // Save invoice with all fields
        $invoice = Invoice::create([
            'invoice_no' => $request->invoice_no,
            'seller_id' => $request->seller_id,
            'customer_id' => $request->customer_id,
            'consignee' => $request->consignee ?: '',
            'invoice_date' => $request->invoice_date,
            'irn' => $irnData['irn'] ?? null,
            'ack_no' => $irnData['ack_no'] ?? null,
            'ack_date' => $irnData['ack_date'] ?? null,
            'delivery_note' => $request->delivery_note,
            'payment_terms' => $request->payment_terms,
            'reference_no' => $request->reference_no,
            'reference_date' => $request->reference_date,
            'other_reference' => $request->other_reference,
            'buyer_order_no' => $request->buyer_order_no,
            'buyer_order_date' => $request->buyer_order_date,
            'dispatch_doc_no' => $request->dispatch_doc_no,
            'delivery_note_date' => $request->delivery_note_date,
            'dispatched_through' => $request->dispatched_through,
            'destination' => $request->destination,
            'terms_of_delivery' => $request->terms_of_delivery,
            'subtotal' => $subtotal,
            'total_tax_amount' => $total_tax,
            'total_invoice_amount' => $total_invoice_amount,
            'amount_in_words' => $amount_in_words,
            'tax_amount_words' => $tax_amount_words,
            'remarks' => $request->remarks,
            'declaration' => $request->declaration ?: 'We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.',
            'authorized_signatory' => $request->authorized_signatory,
            'footer_note' => $request->footer_note,
        ]);

        // Save invoice items
        foreach ($items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'] ?: null,
                'description' => $item['description'],
                'hsn_sac' => $item['hsn_sac'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'rate' => $item['rate'],
                'taxable_value' => $item['taxable_value'],
                'cgst_rate' => $item['cgst_rate'],
                'sgst_rate' => $item['sgst_rate'],
                'igst_rate' => $item['igst_rate'],
                'cgst_amount' => $item['cgst_amount'],
                'sgst_amount' => $item['sgst_amount'],
                'igst_amount' => $item['igst_amount'],
                'total_amount' => $item['total_amount'],
            ]);
        }

        // Save tax summaries (group by HSN and tax rates)
        $taxSummaryData = [];
        foreach ($items as $item) {
            $key = $item['hsn_sac'] . '_' . $item['cgst_rate'] . '_' . $item['sgst_rate'];

            if (!isset($taxSummaryData[$key])) {
                $taxSummaryData[$key] = [
                    'hsn_sac' => $item['hsn_sac'],
                    'taxable_value' => 0,
                    'cgst_rate' => $item['cgst_rate'],
                    'cgst_amount' => 0,
                    'sgst_rate' => $item['sgst_rate'],
                    'sgst_amount' => 0,
                ];
            }

            $taxSummaryData[$key]['taxable_value'] += $item['taxable_value'];
            $taxSummaryData[$key]['cgst_amount'] += $item['cgst_amount'];
            $taxSummaryData[$key]['sgst_amount'] += $item['sgst_amount'];
        }

        foreach ($taxSummaryData as $data) {
            TaxSummary::create([
                'invoice_id' => $invoice->id,
                'hsn_sac' => $data['hsn_sac'],
                'taxable_value' => $data['taxable_value'],
                'cgst_rate' => $data['cgst_rate'],
                'cgst_amount' => $data['cgst_amount'],
                'sgst_rate' => $data['sgst_rate'],
                'sgst_amount' => $data['sgst_amount'],
                'total_tax_amount' => $data['cgst_amount'] + $data['sgst_amount'],
            ]);
        }

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Invoice created successfully!');
    }

    /**
     * Display a specific invoice.
     */
    public function show($id)
    {
        $invoice = Invoice::with(['items', 'taxSummaries', 'seller', 'customer'])->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form to edit an existing invoice.
     */
    public function edit($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        $sellers = Seller::all();
        $customers = Customer::all();
        return view('invoices.edit', compact('invoice', 'sellers', 'customers'));
    }

    /**
     * Update an existing invoice.
     */
    public function update(Request $request, $id)
    {
        $invoice = Invoice::with(['items', 'taxSummaries'])->findOrFail($id);

        // Same validation as store (except unique invoice_no)
        $request->validate([
            'invoice_no' => 'required|string|max:50|unique:invoices,invoice_no,' . $invoice->id,
            'invoice_date' => 'required|date',
            'seller_id' => 'required|exists:sellers,id',
            'customer_id' => 'required|exists:customers,id',
            'consignee' => 'nullable|string|max:255',
            'irn' => 'nullable|string|max:100',
            'ack_no' => 'nullable|string|max:50',
            'ack_date' => 'nullable|date',
            'delivery_note' => 'nullable|string|max:100',
            'payment_terms' => 'nullable|string|max:191',
            'reference_no' => 'nullable|string|max:100',
            'reference_date' => 'nullable|date',
            'other_reference' => 'nullable|string|max:200',
            'buyer_order_no' => 'nullable|string|max:100',
            'buyer_order_date' => 'nullable|date',
            'dispatch_doc_no' => 'nullable|string|max:100',
            'delivery_note_date' => 'nullable|date',
            'dispatched_through' => 'nullable|string|max:100',
            'destination' => 'nullable|string|max:200',
            'terms_of_delivery' => 'nullable|string',
            'remarks' => 'nullable|string',
            'authorized_signatory' => 'nullable|string|max:200',
            'footer_note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.description' => 'required|string|max:191',
            'items.*.hsn_sac' => 'required|string|max:50',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string|max:50',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.cgst_rate' => 'required|numeric|min:0|max:100',
            'items.*.sgst_rate' => 'required|numeric|min:0|max:100',
            'items.*.igst_rate' => 'required|numeric|min:0|max:100',
        ]);

        $items = $request->input('items');

        // Recalculate totals (same as store)
        $subtotal = 0;
        $total_tax = 0;

        foreach ($items as &$item) {
            $item['taxable_value'] = round($item['quantity'] * $item['rate'], 2);
            $item['cgst_amount'] = round($item['taxable_value'] * $item['cgst_rate'] / 100, 2);
            $item['sgst_amount'] = round($item['taxable_value'] * $item['sgst_rate'] / 100, 2);
            $item['igst_amount'] = round($item['taxable_value'] * $item['igst_rate'] / 100, 2);
            $item['total_amount'] = round($item['taxable_value'] + $item['cgst_amount'] + $item['sgst_amount'] + $item['igst_amount'], 2);

            $subtotal += $item['taxable_value'];
            $total_tax += $item['cgst_amount'] + $item['sgst_amount'] + $item['igst_amount'];
        }

        $total_invoice_amount = $subtotal + $total_tax;

        // Convert amounts to words
        $amount_in_words = $this->numberToWords($total_invoice_amount);
        $tax_amount_words = $this->numberToWords($total_tax);

        // Update invoice
        $invoice->update([
            'invoice_no' => $request->invoice_no,
            'seller_id' => $request->seller_id,
            'customer_id' => $request->customer_id,
            'consignee' => $request->consignee ?: '',
            'invoice_date' => $request->invoice_date,
            'irn' => $request->irn,
            'ack_no' => $request->ack_no,
            'ack_date' => $request->ack_date,
            'delivery_note' => $request->delivery_note,
            'payment_terms' => $request->payment_terms,
            'reference_no' => $request->reference_no,
            'reference_date' => $request->reference_date,
            'other_reference' => $request->other_reference,
            'buyer_order_no' => $request->buyer_order_no,
            'buyer_order_date' => $request->buyer_order_date,
            'dispatch_doc_no' => $request->dispatch_doc_no,
            'delivery_note_date' => $request->delivery_note_date,
            'dispatched_through' => $request->dispatched_through,
            'destination' => $request->destination,
            'terms_of_delivery' => $request->terms_of_delivery,
            'subtotal' => $subtotal,
            'total_tax_amount' => $total_tax,
            'total_invoice_amount' => $total_invoice_amount,
            'amount_in_words' => $amount_in_words,
            'tax_amount_words' => $tax_amount_words,
            'remarks' => $request->remarks,
            'declaration' => $request->declaration ?: 'We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.',
            'authorized_signatory' => $request->authorized_signatory,
            'footer_note' => $request->footer_note,
        ]);

        // Delete old items and tax summaries
        $invoice->items()->delete();
        $invoice->taxSummaries()->delete();

        // Save updated items (same as store)
        foreach ($items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'] ?: null,
                'description' => $item['description'],
                'hsn_sac' => $item['hsn_sac'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'rate' => $item['rate'],
                'taxable_value' => $item['taxable_value'],
                'cgst_rate' => $item['cgst_rate'],
                'sgst_rate' => $item['sgst_rate'],
                'igst_rate' => $item['igst_rate'],
                'cgst_amount' => $item['cgst_amount'],
                'sgst_amount' => $item['sgst_amount'],
                'igst_amount' => $item['igst_amount'],
                'total_amount' => $item['total_amount'],
            ]);
        }

        // Save updated tax summaries (same as store)
        $taxSummaryData = [];
        foreach ($items as $item) {
            $key = $item['hsn_sac'] . '_' . $item['cgst_rate'] . '_' . $item['sgst_rate'];

            if (!isset($taxSummaryData[$key])) {
                $taxSummaryData[$key] = [
                    'hsn_sac' => $item['hsn_sac'],
                    'taxable_value' => 0,
                    'cgst_rate' => $item['cgst_rate'],
                    'cgst_amount' => 0,
                    'sgst_rate' => $item['sgst_rate'],
                    'sgst_amount' => 0,
                ];
            }

            $taxSummaryData[$key]['taxable_value'] += $item['taxable_value'];
            $taxSummaryData[$key]['cgst_amount'] += $item['cgst_amount'];
            $taxSummaryData[$key]['sgst_amount'] += $item['sgst_amount'];
        }

        foreach ($taxSummaryData as $data) {
            TaxSummary::create([
                'invoice_id' => $invoice->id,
                'hsn_sac' => $data['hsn_sac'],
                'taxable_value' => $data['taxable_value'],
                'cgst_rate' => $data['cgst_rate'],
                'cgst_amount' => $data['cgst_amount'],
                'sgst_rate' => $data['sgst_rate'],
                'sgst_amount' => $data['sgst_amount'],
                'total_tax_amount' => $data['cgst_amount'] + $data['sgst_amount'],
            ]);
        }

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Invoice updated successfully!');
    }

    /**
     * Delete an invoice.
     */
    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->items()->delete();
        $invoice->taxSummaries()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
    }
}