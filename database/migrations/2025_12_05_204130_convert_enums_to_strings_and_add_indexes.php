<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert members table enum to string
        Schema::table('members', function (Blueprint $table) {
            $table->string('gender', 20)->nullable()->change();
            
            // Add indexes
            $table->index('phone');
            $table->index('email');
        });

        // Convert appointments table enum to string and add indexes
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('status', 20)->default('scheduled')->change();
            
            // Add indexes
            $table->index('member_id');
            $table->index('status');
            $table->index('scheduled_at');
        });

        // Convert subscriptions table enum to string and add indexes
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('status', 20)->default('active')->change();
            
            // Add indexes
            $table->index('member_id');
            $table->index('membership_id');
            $table->index('status');
            $table->index('start_date');
            $table->index('end_date');
            $table->index(['member_id', 'status']); // Composite index for common queries
        });

        // Convert payments table enum to string and add indexes
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_method', 20)->default('cash')->change();
            
            // Add indexes
            $table->index('member_id');
            $table->index('subscription_id');
            $table->index('payment_date');
            $table->index('payment_method');
        });

        // Add indexes to measurements table
        Schema::table('measurements', function (Blueprint $table) {
            $table->index('member_id');
            $table->index('measured_at');
        });

        // Add indexes to memberships table
        Schema::table('memberships', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('membership_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove indexes from members
        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['phone']);
            $table->dropIndex(['email']);
        });

        // Remove indexes from appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['scheduled_at']);
        });

        // Remove indexes from subscriptions
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['membership_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['start_date']);
            $table->dropIndex(['end_date']);
            $table->dropIndex(['member_id', 'status']);
        });

        // Remove indexes from payments
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['subscription_id']);
            $table->dropIndex(['payment_date']);
            $table->dropIndex(['payment_method']);
        });

        // Remove indexes from measurements
        Schema::table('measurements', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['measured_at']);
        });

        // Remove indexes from memberships
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['membership_type']);
        });

        // Note: Converting back to enum would require knowing the exact enum values
        // and could cause data loss if new values were added. 
        // For safety, we're leaving them as strings in the down migration.
    }
};
