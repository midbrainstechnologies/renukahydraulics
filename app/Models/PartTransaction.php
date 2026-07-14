<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'ledger_id',
        'quantity',
        'type',
        'remarks,'
    ];

    public function ledger()
{
    return $this->belongsTo(\App\Models\Ledger::class);
}

public function part()
{
    return $this->belongsTo(\App\Models\Part::class);
}

}
