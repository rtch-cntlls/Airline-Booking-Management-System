<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {

        Schema::create('route_class_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->onDelete('cascade');
            $table->enum('class', ['first', 'business', 'economy']);
            $table->decimal('multiplier', 4, 2)->default(1.00);
            $table->timestamps();
        });

        Schema::create('dynamic_pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_name');
            $table->integer('remaining_seats_threshold')->nullable();
            $table->integer('days_before_departure')->nullable();
            $table->decimal('price_modifier_percentage', 5, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });


        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percentage']);
            $table->decimal('value', 10, 2);
            $table->dateTime('starts_at');
            $table->dateTime('expires_at');
            $table->integer('usage_limit')->nullable();
            $table->integer('used_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('dynamic_pricing_rules');
        Schema::dropIfExists('route_class_prices');
    }
};
