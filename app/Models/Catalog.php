<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    use HasFactory;

    protected $table = 'catalog_groups';

    protected $fillable = ['name', 'number', 'image'];

    
    public function parts()
{
    return $this->belongsToMany(Part::class, 'catalog_group_part', 'catalog_group_id', 'part_id')
        ->withPivot('quantity'); // Include quantity field from pivot table
}

}
