
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_profiles', function (Blueprint $table) {
            $table->id();

            // Vendor account
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Business identity
            $table->string('business_name');
            $table->string('business_type')->nullable();
            $table->string('business_registration_number')->nullable();
            $table->string('tax_identification_number')->nullable();

            // Contact information
            $table->string('business_email')->nullable();
            $table->string('business_phone');
            $table->string('alternative_phone')->nullable();

            // Business address
            $table->string('country')->default('Nigeria');
            $table->string('state');
            $table->string('lga')->nullable();
            $table->string('city');
            $table->string('address');
            $table->string('postal_code')->nullable();

            // Verification
            $table->string('verification_status')->default('pending');
            $table->string('verification_notes')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Account status
            $table->boolean('is_active')->default(false);
            $table->timestamp('suspended_at')->nullable();
            $table->string('suspension_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('verification_status');
            $table->index(['state', 'lga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_profiles');
    }
};
