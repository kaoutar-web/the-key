<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description');
            $table->integer('bedrooms');
            $table->decimal('price', 10, 2);
            $table->string('location');
            $table->string('photo')->nullable();
            $table->string('interior_photos')->nullable();
            $table->string('type'); // À louer, À vendre, Nouveaux logements
            $table->decimal('lat', 10, 7)->nullable(); // Latitude pour Google Maps
            $table->decimal('lng', 10, 7)->nullable(); // Longitude pour Google Maps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
