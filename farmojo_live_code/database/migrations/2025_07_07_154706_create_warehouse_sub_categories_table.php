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
        Schema::create('warehouse_sub_categories', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->foreignId('user_id')->constrained('app_users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('warehouse_categories')->onDelete('cascade');
            $table->text('description');
            $table->json('images')->nullable();
            $table->string('location_url')->nullable();
            $table->string('capacity');
            $table->string('storage_type');
            $table->text('commidity');
            $table->string('availability');
            $table->enum('status', ['approved', 'rejected'])->default('approved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_sub_categories');
    }
};
