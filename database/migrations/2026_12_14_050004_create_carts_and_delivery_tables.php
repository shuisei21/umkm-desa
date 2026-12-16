<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('session_id')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->unique(['cart_id', 'product_id']);
        });

        Schema::create('delivery_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30); // expedition, village_courier, pickup
            $table->boolean('is_enabled')->default(true);
            $table->unsignedBigInteger('flat_rate')->nullable();
            $table->boolean('use_rajaongkir')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['shop_id', 'type']);
        });

        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('zone_name');
            $table->unsignedBigInteger('fee')->default(0);
            $table->string('estimated_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pickup_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('day_label', 50); // e.g., Senin - Sabtu, atau Senin
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('quota')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_slots');
        Schema::dropIfExists('delivery_zones');
        Schema::dropIfExists('delivery_methods');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
