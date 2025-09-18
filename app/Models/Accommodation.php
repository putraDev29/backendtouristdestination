<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accommodation extends Model
{
    use HasFactory;

    protected $table = 'accommodation';
    protected $fillable = [
        'accommodationName', 'category', 'location', 'contact', 'rating', 'price', 'latitude', 'longitude'
    ];

    public $timestamps = false;

    public function touristDestinations()
    {
        return $this->belongsToMany(TouristDestination::class, 'destination_accommodation', 'idAccommodation', 'idDestination')
                    ->withPivot('distance', 'travelTime')
                    ->withTimestamps();
    }
}
