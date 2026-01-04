<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestSession extends Model
{
    protected $fillable = [
        'guest_name',
        'guest_email',
        'guest_token',
        'guest_number',
        'expires_at',
    ];

    protected $dates = ['expires_at'];
}
