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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('membership_id')->constrained()->onDelete('restrict'); // الباقة المشترك بها
            $table->date('start_date'); // تاريخ بداية الاشتراك
            $table->date('end_date'); // تاريخ انتهاء الاشتراك
            $table->decimal('price', 10, 2); // السعر المدفوع (قد يختلف عن سعر الباقة للخصومات)
            $table->decimal('discount', 10, 2)->default(0); // قيمة الخصم
            $table->enum('status', ['active', 'expired', 'expiring_soon', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
