<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ledger extends Model
{
     protected $fillable = [
        'category', 'name', 'alias', 'group_name', 'address', 'state', 'city',
        'pincode', 'mobile_no', 'pan_it_no', 'gstin_uin',
        'opening_balance', 'balance_type', 'is_active'
    ];

    public function entries()
    {
        return $this->hasMany(LedgerEntry::class);
    }

    public function ledgerEntries()
{
    return $this->hasMany(\App\Models\LedgerEntry::class, 'ledger_id');
}

    public function getCurrentBalanceAttribute()
    {
        $debit = $this->entries()->sum('debit');
        $credit = $this->entries()->sum('credit');
        $balance = $this->opening_balance + $debit - $credit;
        return $balance;
    }
}
