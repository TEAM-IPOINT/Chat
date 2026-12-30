<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Parent vendor order
            $table->foreignId('vendor_order_id')
                ->constrained('vendor_orders')
                ->cascadeOnDelete();

            // Product reference
            // Nullable because the product catalogue may be configured separately.
            $table->unsignedBigInteger('product_id')->nullable();

            // Product details saved at the time of purchase
            $table->string('product_name');
            $table->string('product_sku')->nullable();
            $table->text('product_description')->nullable();
            $table->string('product_image')->nullable();

            // Quantity and pricing
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2);

            // Selected product variations and additional information
            $table->json('product_options')->nullable();
            $table->text('special_instructions')->nullable();

            $table->timestamps();

            $table->index('vendor_order_id');
            $table->index('product_id');
            $table->index('product_sku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
