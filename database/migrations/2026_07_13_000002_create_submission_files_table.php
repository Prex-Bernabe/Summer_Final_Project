<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stores every file uploaded during Step 3 (ID document, payment proof,
     * and any number of additional supporting documents), linked back to
     * the sales submission it belongs to.
     */
    public function up(): void
    {
        Schema::create('submission_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_submission_id')
                ->constrained('sales_submissions')
                ->cascadeOnDelete();
            $table->enum('file_type', ['id_document', 'payment_proof', 'additional']);
            $table->string('original_name', 255);
            $table->string('stored_path', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_files');
    }
};
