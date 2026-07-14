<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id','part_id','part_name','part_number', 'hs_code','store_id','qty','rate', 'type','discount_percent','line_total','cgst_val',
        'sgst_val'
    ];

    public function sale() {
        return $this->belongsTo(Sale::class);
    }
    public function part()
{
    return $this->belongsTo(Part::class, 'part_id');
}
}
