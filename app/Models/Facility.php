<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $table = 'facility';

    protected $fillable = [
        'facilityName', 'category', 'location', 'contact', 'openTime', 'closeTime', 'latitude', 'longitude'
    ];

    public $timestamps = false;

    public function touristDestinations()
    {
        return $this->belongsToMany(TouristDestination::class, 'destination_facility', 'idFacility', 'idDestination')
                    ->withPivot('distance', 'travelTime')
                    ->withTimestamps();
    }
}
