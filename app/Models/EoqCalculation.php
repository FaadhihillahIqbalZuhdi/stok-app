<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EoqCalculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'periode',
        'demand',
        'avg_daily_usage',
        'max_daily_usage',
        'eoq',
        'order_frequency',
        'safety_stock',
        'reorder_point',
    ];

    // RELATION
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function recommendation()
    {
        return $this->hasOne(Recommendation::class);
    }
}
