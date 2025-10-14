<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('model')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->decimal('customer_price', 10, 2)->default(0);
            $table->decimal('trader_price', 10, 2)->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_most_buy')->default(false);
            $table->boolean('is_best_deal')->default(false);

            $table->string('engine_model')->nullable();
            $table->string('engine_power')->nullable();
            $table->string('fuel_tank')->nullable();
            $table->string('bucket_capacity')->nullable();
            $table->string('lifting_capacity')->nullable();
            $table->string('digging_depth')->nullable();
            $table->string('operating_weight')->nullable();
            $table->string('dimensions')->nullable();

            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
