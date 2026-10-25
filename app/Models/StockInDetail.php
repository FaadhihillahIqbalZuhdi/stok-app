<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockInDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_in_id',
        'material_id',
        'quantity',
    ];

    // RELATION
    public function stockIn()
    {
        return $this->belongsTo(StockIn::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
