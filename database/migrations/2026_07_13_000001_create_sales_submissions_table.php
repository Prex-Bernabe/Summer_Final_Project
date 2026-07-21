<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SUBO HOTEL - Sales Submission (Booking) master table.
     * Stores the finalized, validated result of the multi-step wizard.
     */
    public function up(): void
    {
        Schema::create('sales_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 20)->unique();

            // Step 1 - Guest Information
            $table->string('full_name', 100);
            $table->string('email', 150);
            $table->string('phone', 20);
            $table->string('address', 255);
            $table->enum('id_type', ['passport', 'national_id', 'drivers_license', 'sss_id', 'umid']);
            $table->string('id_number', 30);

            // Step 2 - Booking Details
            $table->enum('room_type', ['standard', 'deluxe', 'suite', 'presidential']);
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedTinyInteger('number_of_guests');
            $table->unsignedTinyInteger('number_of_rooms');
            $table->text('special_requests')->nullable();
            $table->boolean('add_breakfast')->default(false);
            $table->boolean('add_airport_transfer')->default(false);

            // Pricing snapshot (computed at submission time)
            $table->unsignedInteger('nights');
            $table->decimal('room_subtotal', 10, 2);
            $table->decimal('addons_subtotal', 10, 2);
            $table->decimal('vat_amount', 10, 2);
            $table->decimal('total_amount', 10, 2);

            // Step 4 - Review & Confirm
            $table->boolean('terms_accepted')->default(false);
            $table->string('signature_name', 100);

            $table->enum('status', ['confirmed', 'cancelled'])->default('confirmed');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_submissions');
    }
};
