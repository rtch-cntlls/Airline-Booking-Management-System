<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airplanes', function (Blueprint $table) {
            $table->id();
            $table->string('tail_number')->unique();
            $table->string('model');
            $table->unsignedInteger('total_capacity');
            $table->enum('status', ['active', 'maintenance', 'retired'])->default('active');
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('airplane_id')->constrained()->cascadeOnDelete();
            $table->string('seat_number');
            $table->unsignedInteger('row_number');
            $table->string('column_letter', 4);
            $table->enum('class', ['first', 'business', 'economy']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['airplane_id', 'seat_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
        Schema::dropIfExists('airplanes');
    }
};
