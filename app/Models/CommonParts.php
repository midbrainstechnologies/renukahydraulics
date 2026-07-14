<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class CommonParts extends Model
{
    use HasFactory;

    protected $table = 'common_parts';

    protected $fillable = [
        'name',
        'number',
        'parts_id',
        'model_id',
        'image_path'
    ];

    protected $casts = [
        'parts_id' => 'array',
        'model_id' => 'array',
    ];

    public function parts()
    {
        return $this->belongsToMany(Part::class, 'common_part_part', 'common_part_id', 'part_id');
    }

    public function getModelGroups()
    {
        return $this->model_id ?? [];
    }
}

