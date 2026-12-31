
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            // Delivery references
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('vendor_order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('delivery_number')->unique();

            // Delivery assignment
            $table->foreignId('delivery_agent_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('delivery_method')->default('professional_agent');

            // Delivery status
            $table->string('status')->default('unassigned')->index();

            // Pickup information
            $table->string('pickup_contact_name')->nullable();
            $table->string('pickup_contact_phone')->nullable();
            $table->text('pickup_address')->nullable();
            $table->timestamp('pickup_scheduled_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();

            // Recipient and destination
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('delivery_address');
            $table->string('delivery_city')->nullable();
            $table->string('delivery_state')->nullable();
            $table->string('delivery_postal_code')->nullable();
            $table->string('delivery_country')->default('Nigeria');
            $table->text('delivery_instructions')->nullable();

            // Delivery pricing
            $table->decimal('base_fee', 12, 2)->default(0);
            $table->decimal('distance_fee', 12, 2)->default(0);
            $table->decimal('weight_fee', 12, 2)->default(0);
            $table->decimal('urgency_fee', 12, 2)->default(0);
            $table->decimal('additional_fee', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total_fee', 12, 2)->default(0);
            $table->string('currency', 3)->default('NGN');

            // Delivery scheduling
            $table->timestamp('estimated_delivery_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            // Delivery failure and return management
            $table->string('failure_reason')->nullable();
            $table->text('failure_notes')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->boolean('return_required')->default(false);
            $table->string('return_status')->nullable();

            // Delivery confirmation
            $table->string('recipient_otp_hash')->nullable();
            $table->string('proof_photo_path')->nullable();
            $table->string('pickup_photo_path')->nullable();
            $table->string('recipient_signature_path')->nullable();
            $table->string('confirmed_recipient_name')->nullable();
            $table->timestamp('proof_submitted_at')->nullable();
            $table->decimal('delivery_latitude', 10, 7)->nullable();
            $table->decimal('delivery_longitude', 10, 7)->nullable();

            // Additional information
            $table->text('internal_notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'delivery_agent_id']);
            $table->index(['order_id', 'vendor_order_id']);
            $table->index('estimated_delivery_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
