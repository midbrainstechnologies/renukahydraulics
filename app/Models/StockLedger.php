<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLedger extends Model
{
    protected $fillable = [
        'part_id','store_id','source_type','source_id','qty_in','qty_out','closing_stock'
    ];

    public function part()
{
    return $this->belongsTo(Part::class, 'part_id');
}

public function store()
{
    return $this->belongsTo(Store::class, 'store_id');
}
}
