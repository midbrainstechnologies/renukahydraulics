<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LedgerEntry extends Model
{
     protected $fillable = [
        'ledger_id', 'date', 'voucher_type', 'voucher_no',
        'particular', 'debit', 'credit', 'balance'
    ];

    public function ledger()
    {
        return $this->belongsTo(Ledger::class);
    }
}
