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
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->string('payment_status')->default('pending')->after('total_amount'); // pending, paid, refunded, failed
            $table->string('payment_method')->nullable()->after('payment_status'); // bank_transfer, paypal, stripe, cash
            $table->string('payment_reference')->nullable()->after('payment_method'); // transaction ID or reference
            $table->decimal('deposit_amount', 10, 2)->nullable()->after('payment_reference');
            $table->decimal('remaining_balance', 10, 2)->nullable()->after('deposit_amount');
            $table->timestamp('payment_completed_at')->nullable()->after('remaining_balance');
            $table->text('payment_notes')->nullable()->after('payment_completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->dropColumn([
                'payment_status',
                'payment_method',
                'payment_reference',
                'deposit_amount',
                'remaining_balance',
                'payment_completed_at',
                'payment_notes',
            ]);
        });
    }
};
