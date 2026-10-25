<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockHistories extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'material_id',
        'reference_type',
        'reference_id',
        'history_date',
        'transaction_type',
        'qty_in',
        'qty_out',
        'beginning_stock',
        'ending_stock',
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

    public function reference()
    {
        return $this->morphTo();
    }
}
