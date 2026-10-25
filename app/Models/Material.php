<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'unit_id',
        'material_code',
        'material_name',
        'purchase_price',
        'current_stock',
        'lead_time',
        'ordering_cost',
        'holding_cost',
        'description',
    ];

    // RELATION
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function recipeDetails()
    {
        return $this->hasMany(RecipeDetail::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class);
    }

    public function usageMaterials()
    {
        return $this->hasMany(UsageMaterial::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockInDetail::class);
    }

    public function stockHistory()
    {
        return $this->hasMany(StockHistories::class);
    }

    public function eoq()
    {
        return $this->hasMany(EOQCalculation::class);
    }

    public function currentEoq()
    {
        return $this->hasOne(EOQCalculation::class, 'material_id')
            ->where('periode', now()->format('Y-m'));
    }
}
