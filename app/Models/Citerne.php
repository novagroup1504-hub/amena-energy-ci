<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Citerne extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom', 'immatriculation', 'capacite_litres', 'statut', 'notes',
    ];

    public function transports()
    {
        return $this->hasMany(Transport::class);
    }

    public function isActive(): bool
    {
        return $this->statut === 'active';
    }

    public function label(): string
    {
        $label = $this->nom;
        if ($this->immatriculation) {
            $label .= ' — ' . $this->immatriculation;
        }
        return $label;
    }

    public function scopeActive($query)
    {
        return $query->where('statut', 'active');
    }
}
