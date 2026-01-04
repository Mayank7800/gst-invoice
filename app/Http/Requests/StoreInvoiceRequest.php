<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true; // allow all users, customize as needed
    }

    public function rules()
    {
        return [
            'invoice_no'   => 'required|unique:invoices,invoice_no',
            'seller_id'    => 'required|exists:sellers,id',
            'customer_id'  => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'items'        => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:1',
            'items.*.rate'        => 'required|numeric|min:0',
            'items.*.cgst_rate'   => 'nullable|numeric|min:0',
            'items.*.sgst_rate'   => 'nullable|numeric|min:0',
            'items.*.igst_rate'   => 'nullable|numeric|min:0',
        ];
    }
}
