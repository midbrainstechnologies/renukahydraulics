<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreStockTransferItem extends Model
{
    protected $fillable = [
        'transfer_id',
        'part_id',
        'qty'
    ];

    public function part() {
        return $this->belongsTo(Part::class);
    }
}
