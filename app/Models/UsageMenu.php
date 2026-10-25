<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsageMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'usage_id',
        'menu_id',
        'quantity'
    ];

    // RELATION
    public function usage()
    {
        return $this->belongsTo(Usage::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
