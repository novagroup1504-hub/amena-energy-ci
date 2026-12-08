<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportAllocation extends Model
{
    use HasFactory;

    protected $fillable = ['transport_id', 'station_id', 'volume', 'rate_snapshot', 'amount'];

    protected $casts = [
        'volume'        => 'integer',
        'rate_snapshot' => 'integer',
        'amount'        => 'integer',
    ];

    public function transport()
    {
        return $this->belongsTo(Transport::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
