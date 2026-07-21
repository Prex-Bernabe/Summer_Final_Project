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
        // Add indexes to sales_submissions for frequently filtered columns
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->index('approval_status');
            $table->index('check_in_date');
            $table->index('check_out_date');
            $table->index('room_type');
            $table->index(['approval_status', 'check_in_date']);
            $table->index(['room_type', 'approval_status']);
        });

        // Add composite index to products for common filter combinations
        Schema::table('products', function (Blueprint $table) {
            $table->index(['category_id', 'is_active']);
            $table->index('is_active');
        });

        // Add index to categories for ordering
        Schema::table('categories', function (Blueprint $table) {
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->dropIndex(['approval_status']);
            $table->dropIndex(['check_in_date']);
            $table->dropIndex(['check_out_date']);
            $table->dropIndex(['room_type']);
            $table->dropIndex(['approval_status', 'check_in_date']);
            $table->dropIndex(['room_type', 'approval_status']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['category_id', 'is_active']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });
    }
};
