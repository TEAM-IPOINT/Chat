<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_orders', function (Blueprint $table) {
            $table->id();

            // Parent customer checkout
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Vendor account
            $table->foreignId('vendor_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Unique reference for this vendor's portion
            $table->string('vendor_order_number', 50)->unique();

            // Vendor order financial summary
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            // Vendor fulfilment workflow
            $table->string('status', 40)->default('awaiting_vendor_acceptance');
            $table->text('rejection_reason')->nullable();
            $table->text('vendor_notes')->nullable();

            // Vendor-managed or platform-managed delivery
            $table->string('delivery_method', 40)->nullable();

            // Assigned professional delivery agent
            $table->foreignId('delivery_agent_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Important workflow timestamps
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('processing_started_at')->nullable();
            $table->timestamp('ready_for_pickup_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index(['vendor_id', 'status']);
            $table->index(['delivery_agent_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_orders');
    }
};
