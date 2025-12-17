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
        Schema::create('tradehub_inner_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('app_users')->onDelete('cascade');
            $table->string('name');
            $table->foreignId('tradehub_cat_id')->constrained()->onDelete('cascade');
            $table->foreignId('tradehub_subcat_id')->constrained()->onDelete('cascade');
            $table->foreignId('tradehub_inner_cat_id')->constrained()->onDelete('cascade');
            $table->text('description');
            $table->json('images')->nullable();
            $table->string('price');
            $table->string('currency');
            $table->string('quantity_available');
            $table->string('quantity_weight');
            $table->string('location_url')->nullable();
            $table->string('location_text');
            $table->enum('status', ['approved', 'rejected'])->default('approved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tradehub_inner_sub_categories');
    }
};
