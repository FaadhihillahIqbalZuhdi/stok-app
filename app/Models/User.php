<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // ROLE
    public function isAdmin()
    {
        return $this->role->name === 'admin';
    }

    public function isEmployee()
    {
        return $this->role->name === 'employee';
    }

    public function hasRole($roles)
    {
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        return in_array($this->role->name, $roles);
    }

    // RELATION
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function usages()
    {
        return $this->hasMany(Usage::class);
    }

    public function stockHistories()
    {
        return $this->hasMany(StockHistories::class);
    }

    public function stockIn()
    {
        return $this->hasMany(StockIn::class);
    }

    public function stockOpname()
    {
        return $this->hasMany(StockOpname::class);
    }
}
