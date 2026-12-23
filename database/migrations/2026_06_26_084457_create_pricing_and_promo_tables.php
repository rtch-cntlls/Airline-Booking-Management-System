<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_class_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->enum('class', ['first', 'business', 'economy']);
            $table->decimal('multiplier', 6, 4)->default(1.0000);
            $table->timestamps();

            $table->unique(['route_id', 'class']);
        });

        Schema::create('dynamic_pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_name');
            $table->unsignedInteger('remaining_seats_threshold')->nullable();
            $table->unsignedInteger('days_before_departure')->nullable();
            $table->decimal('price_modifier_percentage', 5, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->enum('type', ['fixed', 'percentage']);
            $table->decimal('value', 10, 2);
            $table->dateTime('starts_at');
            $table->dateTime('expires_at');
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('dynamic_pricing_rules');
        Schema::dropIfExists('route_class_prices');
    }
};
