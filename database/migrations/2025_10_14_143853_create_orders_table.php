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
        Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('product');
    $table->decimal('subtotal', 10, 2);
    $table->decimal('tax', 10, 2);
    $table->decimal('shipping_charge', 10, 2);
    $table->decimal('total_amount', 10, 2);
    $table->string('shipping_address');
    $table->string('payment_proof')->nullable();
    $table->string('utr')->nullable();
    $table->string('status');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};



// database/migrations/xxxx_xx_xx_create_orders_table.php


// database/migrations/xxxx_xx_xx_create_order_statuses_table.php

