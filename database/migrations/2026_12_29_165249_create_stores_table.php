
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vendor_profile_id')
                ->constrained()
                ->cascadeOnDelete();

            // Store identity
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Store branding
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();

            // Contact information
            $table->string('email')->nullable();
            $table->string('phone');

            // Store location
            $table->string('country')->default('Nigeria');
            $table->string('state');
            $table->string('lga')->nullable();
            $table->string('city');
            $table->string('address');
            $table->string('postal_code')->nullable();

            // Optional geographical coordinates
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Store operations
            $table->json('operating_hours')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('is_open')->default(false);
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index(['state', 'lga']);
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
