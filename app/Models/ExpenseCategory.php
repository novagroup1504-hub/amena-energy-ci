<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'active'];

    protected $casts = ['active' => 'boolean'];

    // type: route, gasoil, supplementaire
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function isRoute(): bool      { return $this->type === 'route'; }
    public function isGasoil(): bool     { return $this->type === 'gasoil'; }
    public function isSupp(): bool       { return $this->type === 'supplementaire'; }
}
