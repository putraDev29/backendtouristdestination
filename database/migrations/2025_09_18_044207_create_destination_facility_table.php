<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinationfacility', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idDestination');
            $table->unsignedBigInteger('idFacility');
            $table->decimal('distance', 8, 2)->nullable();
            $table->string('travelTime', 50)->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('idDestination')->references('id')->on('touristdestination')->onDelete('cascade');
            $table->foreign('idFacility')->references('id')->on('facility')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinationfacility');
    }
};