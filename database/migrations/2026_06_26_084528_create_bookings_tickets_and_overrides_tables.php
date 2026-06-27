<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference', 6)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'refunded'])->default('pending');
            $table->foreignId('promo_code_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('flight_id')->constrained()->onDelete('cascade');
            $table->foreignId('seat_id')->constrained()->onDelete('restrict');

            $table->string('passenger_first_name');
            $table->string('passenger_last_name');
            $table->string('passenger_passport_number')->nullable();
            
            $table->decimal('final_price', 10, 2); 
            $table->timestamps();
            

            $table->unique(['flight_id', 'seat_id']);
        });

        Schema::create('booking_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('users')->onDelete('restrict');
            $table->string('action_type');
            $table->text('reason');
            $table->decimal('refund_amount', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('booking_overrides');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('bookings');
    }
};
