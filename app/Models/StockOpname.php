<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'material_id',
        'opname_date',
        'system_stock',
        'actual_stock',
        'difference',
        'note',
    ];

    // RELATION
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function histories()
    {
        return $this->morphMany(StockHistories::class, 'reference');
    }
}
