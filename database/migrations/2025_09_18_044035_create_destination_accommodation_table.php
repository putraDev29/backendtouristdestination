<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinationaccommodation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idDestination');
            $table->unsignedBigInteger('idAccommodation');
            $table->decimal('distance', 8, 2)->nullable();
            $table->string('travelTime', 50)->nullable();
            $table->timestamps();

            $table->foreign('idDestination')->references('id')->on('touristdestination')->onDelete('cascade');
            $table->foreign('idAccommodation')->references('id')->on('accommodation')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinationaccommodation');
    }
};
