<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
       'invoice_no','customer_id','store_id','sale_date', 'apply_gst',
       'subtotal','discount','total','narration','cash_credit', 'reference_no', 'cash_discount','cgst',
        'sgst'
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function customer()
    {
        return $this->belongsTo(Ledger::class, 'customer_id');
    }

}
