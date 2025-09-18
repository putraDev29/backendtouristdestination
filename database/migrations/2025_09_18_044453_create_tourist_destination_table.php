<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('touristdestination', function (Blueprint $table) {
            $table->id();
            $table->string('destinationName', 150);
            $table->string('location', 255)->nullable();
            $table->string('category', 100)->nullable();
            $table->text('description')->nullable();
            $table->time('openTime')->nullable();
            $table->time('closeTime')->nullable();
            $table->decimal('ticketPrice', 12, 2)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('image', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('touristdestination');
    }
};
