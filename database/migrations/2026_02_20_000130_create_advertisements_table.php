<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_purchase_id')->constrained('package_purchases')->cascadeOnDelete();
            $table->string('product_category_type');
            $table->string('food_name');
            $table->string('company_name');
            $table->string('image_path')->nullable();
            $table->date('manufacture_date');
            $table->decimal('product_price', 10, 2);
            $table->boolean('cash_only_discount')->default(false);
            $table->string('location');
            $table->string('telephone_no', 30);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
