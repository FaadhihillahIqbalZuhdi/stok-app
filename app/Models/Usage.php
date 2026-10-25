<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'usage_date',
        'type',
        'description'
    ];

    // RELATION
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menu()
    {
        return $this->hasMany(UsageMenu::class);
    }

    public function material()
    {
        return $this->hasMany(UsageMaterial::class);
    }

    public function histories()
    {
        return $this->morphMany(StockHistories::class, 'reference');
    }
}
