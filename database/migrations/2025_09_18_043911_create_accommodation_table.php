<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodation', function (Blueprint $table) {
            $table->id();
            $table->string('accommodationName', 150);
            $table->string('category', 100)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('contact', 100)->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodation');
    }
};
