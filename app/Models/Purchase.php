<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'invoice_no',
        'supplier_id',
        'store_id',
        'purchase_date',
        'cash_credit',
        'subtotal',
        'discount',
        'cash_discount',
        'total',
        'narration',
        'reference_no',
        'cgst',
        'sgst'
    ];

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Ledger::class, 'supplier_id');
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}

