<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'state',
        'state_code',
        'pincode',
        'gstin',
        'contact_no',
        'email',
    ];

    /**
     * Get the invoices where this customer is the buyer.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get the invoices where this customer is the consignee.
     */
    public function consigneeInvoices()
    {
        return $this->hasMany(Invoice::class, 'consignee');
    }

    /**
     * Get the full address attribute.
     */
    public function getFullAddressAttribute()
    {
        $addressParts = array_filter([
            $this->address,
            $this->city,
            $this->state . ' - ' . $this->pincode
        ]);
        
        return implode(', ', $addressParts);
    }

    /**
     * Get the state with code attribute.
     */
    public function getStateWithCodeAttribute()
    {
        return $this->state . ', CODE: ' . $this->state_code;
    }

    /**
     * Check if customer has GSTIN.
     */
    public function hasGstin()
    {
        return !empty($this->gstin);
    }
}