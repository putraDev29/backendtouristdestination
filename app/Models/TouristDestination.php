<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristDestination extends Model
{
    use HasFactory;

    protected $table = 'touristdestination';
    protected $casts = [
    'openTime'  => 'datetime:H:i',
    'closeTime' => 'datetime:H:i',
];

    protected $fillable = [
        'destinationName', 'location', 'category', 'description',
        'openTime', 'closeTime', 'ticketPrice', 'latitude', 'longitude', 'image'
    ];

    public $timestamps = false;

    public function accommodations()
    {
        return $this->belongsToMany(Accommodation::class, 'destinationaccommodation', 'idDestination', 'idAccommodation')
                    ->withPivot('distance', 'travelTime');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'destinationfacility', 'idDestination', 'idFacility')
                    ->withPivot('distance', 'travelTime');
    }
}
