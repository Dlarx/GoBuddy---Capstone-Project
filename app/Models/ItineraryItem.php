<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItineraryItem extends Model
{
    protected $fillable = [
        'itinerary_id',
        'day_label',
        'date',
        'time',
        'destination',
    ];

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class);
    }
}

