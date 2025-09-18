<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class DestinationAccommodation extends Pivot
{
    use HasFactory;

    protected $table = 'destinationaccommodation';
    protected $fillable = ['idDestination', 'idAccommodation', 'distance', 'travelTime'];
    public $timestamps = false;
}
