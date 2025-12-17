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
        Schema::create('crop_essentials', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('image');
            $table->text('brand_link');
            $table->foreignId('user_id')->constrained('app_users')->onDelete('cascade');
            $table->enum('status', ['approved', 'rejected'])->default('approved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crop_essentials');
    }
};
