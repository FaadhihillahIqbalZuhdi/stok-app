<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsageMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'usage_id',
        'material_id',
        'qty_out',
    ];

    // RELATION
    public function usage()
    {
        return $this->belongsTo(Usage::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
