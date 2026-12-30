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

            // Customer and order identification
            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('order_number', 50)->unique();

            // Financial summary
            $table->string('currency', 3)->default('NGN');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('tax', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Payment tracking - separate from order fulfilment
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_status', 30)->default('pending');
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();

            // Overall order fulfilment status
            $table->string('order_status', 40)->default('pending');

            // Delivery recipient and address
            $table->string('recipient_name');
            $table->string('recipient_phone', 30);
            $table->string('delivery_address');
            $table->string('delivery_city')->nullable();
            $table->string('delivery_state')->nullable();
            $table->string('delivery_postal_code', 20)->nullable();
            $table->string('delivery_country')->default('Nigeria');
            $table->text('delivery_instructions')->nullable();

            // Cancellation and additional information
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['customer_id', 'created_at']);
            $table->index(['order_status', 'created_at']);
            $table->index(['payment_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
