<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transport extends Model
{
    use HasFactory;

    protected $table = 'transport';

    protected $fillable = [
        'vehicle_details',
        'transport_name',
        'party_name',
        'phone',
        'address',
        'state',
        'city',
        'pincode',
        'from_to'
    ];
}

