<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'product_id',
        'description',
        'hsn_sac',
        'quantity',
        'unit',
        'rate',
        'taxable_value',
        'cgst_rate',
        'sgst_rate',
        'igst_rate',
        'cgst_amount',
        'sgst_amount',
        'igst_amount',
        'total_amount',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'rate' => 'decimal:2',
        'taxable_value' => 'decimal:2',
        'cgst_rate' => 'decimal:2',
        'sgst_rate' => 'decimal:2',
        'igst_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'igst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the invoice that owns the invoice item.
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Get the product that owns the invoice item.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate taxable value from quantity and rate.
     */
    public function calculateTaxableValue()
    {
        return $this->quantity * $this->rate;
    }

    /**
     * Calculate CGST amount.
     */
    public function calculateCgstAmount()
    {
        return ($this->taxable_value * $this->cgst_rate) / 100;
    }

    /**
     * Calculate SGST amount.
     */
    public function calculateSgstAmount()
    {
        return ($this->taxable_value * $this->sgst_rate) / 100;
    }

    /**
     * Calculate IGST amount.
     */
    public function calculateIgstAmount()
    {
        return ($this->taxable_value * $this->igst_rate) / 100;
    }

    /**
     * Calculate total tax amount.
     */
    public function getTotalTaxAmountAttribute()
    {
        return $this->cgst_amount + $this->sgst_amount + $this->igst_amount;
    }

    /**
     * Calculate total amount including tax.
     */
    public function calculateTotalAmount()
    {
        return $this->taxable_value + $this->total_tax_amount;
    }

    /**
     * Get total tax rate.
     */
    public function getTotalTaxRateAttribute()
    {
        return $this->cgst_rate + $this->sgst_rate + $this->igst_rate;
    }

    /**
     * Auto-calculate values before saving.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            // Calculate taxable value if not set
            if (empty($item->taxable_value)) {
                $item->taxable_value = $item->calculateTaxableValue();
            }

            // Calculate tax amounts if not set
            if (empty($item->cgst_amount)) {
                $item->cgst_amount = $item->calculateCgstAmount();
            }
            if (empty($item->sgst_amount)) {
                $item->sgst_amount = $item->calculateSgstAmount();
            }
            if (empty($item->igst_amount)) {
                $item->igst_amount = $item->calculateIgstAmount();
            }

            // Calculate total amount if not set
            if (empty($item->total_amount)) {
                $item->total_amount = $item->calculateTotalAmount();
            }
        });
    }
}