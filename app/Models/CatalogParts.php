<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogParts extends Model
{
    use HasFactory;

    protected $table = 'catalog_parts';

    protected $fillable = [
        'name',
        'number',
        'parts_id',
    ];

    protected $casts = [
        'parts_id' => 'array',
    ];

    public function parts()
    {
        return $this->belongsToMany(Part::class, 'catalog_part_part', 'catalog_part_id', 'part_id');
    }
}
