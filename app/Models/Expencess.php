<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expencess extends Model
{
     protected $fillable = [
        'naration_date',
        'naration',
        'amt_type',
        'credit_amt',
        'debit_amt',
    ];
}
