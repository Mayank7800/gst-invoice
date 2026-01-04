<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxSummary extends Model
{
    use HasFactory;

    protected $table = 'tax_summaries';

    protected $fillable = [
        'invoice_id',
        'hsn_sac',
        'taxable_value',
        'cgst_rate',
        'cgst_amount',
        'sgst_rate',
        'sgst_amount',
        'total_tax_amount',
    ];

    protected $casts = [
        'taxable_value' => 'decimal:2',
        'cgst_rate' => 'decimal:2',
        'cgst_amount' => 'decimal:2',
        'sgst_rate' => 'decimal:2',
        'sgst_amount' => 'decimal:2',
        'total_tax_amount' => 'decimal:2',
    ];

    /**
     * Get the invoice that owns the tax summary.
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Calculate total tax amount.
     */
    public function calculateTotalTaxAmount()
    {
        return $this->cgst_amount + $this->sgst_amount;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($taxSummary) {
            if (empty($taxSummary->total_tax_amount)) {
                $taxSummary->total_tax_amount = $taxSummary->calculateTotalTaxAmount();
            }
        });
    }
    
}