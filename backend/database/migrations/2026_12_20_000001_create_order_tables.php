<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->string('currency', 3);
            $table->string('payment_status');
            $table->json('payer');
            $table->json('invoice');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->string('client_name');
            $table->unsignedInteger('quantity');
            $table->string('unit');
            $table->string('supplier_name')->nullable();
            $table->string('supplier_sku')->nullable();
            $table->unsignedBigInteger('unit_price_kopecks')->nullable();
            $table->string('shipping_eta')->nullable();
            $table->unique(['order_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
