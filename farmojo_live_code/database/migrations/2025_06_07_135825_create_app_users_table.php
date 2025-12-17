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
        Schema::create('app_users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('current_location')->nullable();
            $table->string('form_name')->nullable();
            $table->string('farm_quantity')->nullable();
            $table->enum('size_unit', ['acres', 'hectares'])->nullable();
            $table->string('profile_image')->nullable(); 
            $table->string('country_code')->nullable();
            $table->string('number')->unique();
            $table->foreignId('district_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('country_id')->nullable();
            $table->longText('crop_id')->nullable();
            $table->foreignId('profession_id')->nullable();
            $table->string('otp')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->rememberToken();
            $table->string('device_id')->nullable();
            $table->string('device_token')->nullable();
            $table->enum('device_type', ['ios', 'android'])->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_users');
    }
};
