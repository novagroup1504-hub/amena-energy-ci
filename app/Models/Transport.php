<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'citerne_id', 'date', 'reference', 'notes', 'total_amount',
        'status', 'created_by', 'validated_by', 'validated_at',
    ];

    protected $casts = [
        'date'         => 'date',
        'validated_at' => 'datetime',
        'total_amount' => 'integer',
    ];

    public function citerne()
    {
        return $this->belongsTo(Citerne::class);
    }

    public function allocations()
    {
        return $this->hasMany(TransportAllocation::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isValidated(): bool
    {
        return $this->status === 'validated';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function scopeForPeriod($query, string $from, string $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }

    public function scopeValidated($query)
    {
        return $query->where('status', 'validated');
    }
}
