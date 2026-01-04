<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{   
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'seller_id',
        'customer_id',
        'consignee',
        'invoice_date',
        'irn',
        'ack_no',
        'ack_date',
        'delivery_note',
        'payment_terms',
        'reference_no',
        'reference_date',
        'other_reference',
        'buyer_order_no',
        'buyer_order_date',
        'dispatch_doc_no',
        'delivery_note_date',
        'dispatched_through',
        'destination',
        'terms_of_delivery',
        'subtotal',
        'total_tax_amount',
        'total_invoice_amount',
        'amount_in_words',
        'tax_amount_words',
        'remarks',
        'declaration',
        'authorized_signatory',
        'footer_note',
    ];


    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
    public function taxSummaries()
    {
        return $this->hasMany(TaxSummary::class);
    }
    public function consignee() {
        return $this->belongsTo(Customer::class, 'consignee');
    }
    

}
