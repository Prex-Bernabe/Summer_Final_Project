<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SUBO HOTEL - now that booking requires a signed-in guest, tie every
     * submission back to the User account that made it.
     */
    public function up(): void
    {
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sales_submissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
