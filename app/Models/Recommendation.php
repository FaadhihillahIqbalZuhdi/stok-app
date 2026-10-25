<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'eoq_calculation_id',
        'recommended_qty',
        'status',
    ];

    // RELATION
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function eoq()
    {
        return $this->belongsTo(EoqCalculation::class);
    }
}
