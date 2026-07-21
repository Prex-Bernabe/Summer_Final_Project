<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            // 'general' | 'date_change' | 'refund'
            $table->string('request_type')->default('general')->after('is_read');

            // null = no refund requested, 'pending' = requested, 'confirmed' = admin confirmed
            $table->string('refund_status')->nullable()->after('request_type');

            // Admin note sent back to customer when refund is confirmed
            $table->text('refund_notes')->nullable()->after('refund_status');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['request_type', 'refund_status', 'refund_notes']);
        });
    }
};
