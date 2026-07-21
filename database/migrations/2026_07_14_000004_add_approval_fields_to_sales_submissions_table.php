<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SUBO HOTEL - Admin booking approval workflow.
     * Adds columns needed for hotel admin staff to accept or reject a
     * submitted booking application, independent of the existing
     * 'status' column (which tracks confirmed/cancelled for the guest).
     *
     * These are purely additive columns (no ALTER on the existing 'status'
     * enum), so this migration is safe to run on both MySQL and SQLite.
     */
    public function up(): void
    {
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->string('approval_status', 20)->default('pending')->after('status');
            $table->foreignId('reviewed_by')->nullable()->after('approval_status')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('admin_notes')->nullable()->after('reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn(['approval_status', 'reviewed_at', 'admin_notes']);
        });
    }
};
