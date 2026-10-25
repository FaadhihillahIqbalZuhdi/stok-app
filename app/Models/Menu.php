<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_code',
        'menu_name',
        'category',
        'selling_price',
        'description',
    ];

    // RELATION
    public function recipeDetails()
    {
        return $this->hasMany(RecipeDetail::class);
    }

    public function usageMenus()
    {
        return $this->hasMany(UsageMenu::class);
    }
}
