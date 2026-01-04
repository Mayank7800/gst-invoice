<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $invoiceId = $this->route('invoice'); // Get current invoice ID

        return [
            'invoice_no'   => 'required|unique:invoices,invoice_no,' . $invoiceId,
            'seller_id'    => 'required|exists:sellers,id',
            'customer_id'  => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'items'        => 'nullable|array',
            'items.*.description' => 'required_with:items|string',
            'items.*.quantity'    => 'required_with:items|numeric|min:1',
            'items.*.rate'        => 'required_with:items|numeric|min:0',
        ];
    }
}
