<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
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
        'pan_no',
        'cin',
        'contact_no',
        'email',
    ];

    /**
     * Get the products for the seller.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the invoices for the seller.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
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
}