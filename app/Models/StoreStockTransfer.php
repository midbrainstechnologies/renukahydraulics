<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreStockTransfer extends Model
{
    protected $fillable = [
        'from_store_id',
        'to_store_id',
        'transfer_no',
        'transfer_date',
        'narration'
    ];

    public function items() {
        return $this->hasMany(StoreStockTransferItem::class, 'transfer_id');
    }

    public function fromStore() {
        return $this->belongsTo(Store::class, 'from_store_id');
    }

    public function toStore() {
        return $this->belongsTo(Store::class, 'to_store_id');
    }
}
