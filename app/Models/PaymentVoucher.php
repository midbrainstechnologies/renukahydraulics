<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentVoucher extends Model
{
    use HasFactory;

    protected $fillable=[
        'ledger_id',	'voucher_no',	'date',	'contact_no',	'amount', 	'payment_mode', 	'narration', 	'closing_balance',

    ];
}
