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
    Schema::table('products', function (Blueprint $table) {
        $table->integer('min_order_qty')->default(1)->after('dimensions');
        $table->boolean('allow_quote_request')->default(false)->after('min_order_qty');
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['min_order_qty', 'allow_quote_request']);
    });
}

};
