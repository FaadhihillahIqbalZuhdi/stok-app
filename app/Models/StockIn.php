<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'transaction_code',
        'transaction_date',
        'note',
    ];

    // RELATION
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
    {
        return $this->hasMany(StockInDetail::class);
    }

    public function histories()
    {
        return $this->morphMany(StockHistories::class, 'reference');
    }
}
