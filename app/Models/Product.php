<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'hsn_sac',
        'unit',
        'rate',
        'cgst_rate',
        'sgst_rate',
        'igst_rate',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'cgst_rate' => 'decimal:2',
        'sgst_rate' => 'decimal:2',
        'igst_rate' => 'decimal:2',
    ];

    /**
     * Get the seller that owns the product.
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Get the invoice items for the product.
     */
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Calculate rate with tax included.
     */
    public function getRateWithTaxAttribute()
    {
        $taxRate = $this->cgst_rate + $this->sgst_rate + $this->igst_rate;
        return $this->rate * (1 + ($taxRate / 100));
    }

    /**
     * Get total tax rate.
     */
    public function getTotalTaxRateAttribute()
    {
        return $this->cgst_rate + $this->sgst_rate + $this->igst_rate;
    }

    /**
     * Check if product has description.
     */
    public function hasDescription()
    {
        return !empty($this->description);
    }
}