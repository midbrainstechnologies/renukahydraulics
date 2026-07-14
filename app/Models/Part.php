<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'number',
        'type',
        'model_catagory',
        'size',
        'base_price',
        'cost_price',
        'selling_price',
        'mrp',
        'availability',
        'supplied',
        'hs_code',
        'gst_details',
        'shelf_number',
        'stock',
        'measurments',
        'remarks',
        'min_quantity',
        'model_id',
        'group_id',
        'catalog_id',
        'common_parts_id'
    ];

    public function model()
    {
        return $this->belongsTo(Models::class, 'model_id');  // Foreign key is model_id
    }

    // Define the one-to-many relationship with Group
    public function group()
    {
        return $this->belongsTo(Groups::class, 'group_id');  // Foreign key is group_id
    }

    public function catalog()
    {
        return $this->belongsTo(Catalog::class, 'catalog_id');  // Foreign key is group_id
    }

    public function commonParts()
{
    return $this->belongsToMany(CommonParts::class, 'common_part_part', 'part_id', 'common_part_id');
}


    // Part.php
    public function images()
    {
        return $this->hasMany(PartImage::class);
    }

}
