<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class DestinationFacility extends Pivot
{
    use HasFactory;

    protected $table = 'destinationfacility';
    protected $fillable = ['idDestination', 'idFacility', 'distance', 'travelTime'];
    public $timestamps = false;
}
