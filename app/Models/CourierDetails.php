<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourierDetails extends Model
{
    protected $fillable = [
        'date',           
        'name',           
        'contact_number', 
        'courier_type',   
        'track_no',       
        'item',           
        'courier_address',
    ];
}
