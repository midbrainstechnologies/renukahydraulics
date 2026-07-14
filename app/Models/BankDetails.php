<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankDetails extends Model
{
    use HasFactory;

    protected $table = 'bank_details';

    protected $fillable = [
        'acc_name',
        'phone',
        'email',
        'city',
        'state',
        'pincode',
        'address',
        'pan_it_no',
        'gstin_uin',
        'bank_name',
        'account_no',
        'ifsc',
        'bank_city',
        'bank_state',
        'bank_pincode',
    ];
}
