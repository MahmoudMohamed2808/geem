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
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "اشتراك شهري", "اشتراك ربع سنوي"
            $table->text('description')->nullable(); // وصف الباقة
            $table->decimal('price', 10, 2); // سعر الباقة
            $table->string('membership_type')->default('monthly'); // monthly, quarterly, semi_annual, yearly
            $table->integer('duration_months')->default(1); // مدة الاشتراك بالأشهر
            $table->json('features')->nullable(); // مميزات الباقة
            $table->boolean('is_active')->default(true); // هل الباقة متاحة للاشتراك
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
