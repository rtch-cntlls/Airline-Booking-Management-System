<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('iata_code', 3)->unique();
            $table->string('name');
            $table->string('city');
            $table->string('country');
            $table->string('timezone');
            $table->timestamps();
        });

        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departure_airport_id')->constrained('airports')->cascadeOnDelete();
            $table->foreignId('arrival_airport_id')->constrained('airports')->cascadeOnDelete();
            $table->unsignedInteger('distance_miles');
            $table->decimal('base_price', 10, 2);
            $table->unsignedInteger('estimated_duration_minutes');
            $table->timestamps();

            $table->unique(['departure_airport_id', 'arrival_airport_id']);
        });

        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number')->unique();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('airplane_id')->constrained()->cascadeOnDelete();
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->enum('status', ['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'])->default('Scheduled');
            $table->timestamps();

            $table->index(['status', 'departure_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flights');
        Schema::dropIfExists('routes');
        Schema::dropIfExists('airports');
    }
};
