<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            // Main customer order
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Optional vendor sub-order
            $table->foreignId('vendor_order_id')
                ->nullable()
                ->constrained('vendor_orders')
                ->cascadeOnDelete();

            // User responsible for the change
            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Status transition
            $table->string('old_status', 40)->nullable();
            $table->string('new_status', 40);

            // Explanation or administrative note
            $table->text('note')->nullable();

            // Additional information, such as delivery evidence references
            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'created_at']);
            $table->index(['vendor_order_id', 'created_at']);
            $table->index(['changed_by', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
