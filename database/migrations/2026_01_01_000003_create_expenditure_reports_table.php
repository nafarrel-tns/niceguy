<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenditure_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_sector_id')->constrained('facility_sectors')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('vendor_name');
            $table->decimal('amount', 15, 2);
            $table->string('receipt_document')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending | verified | rejected
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenditure_reports');
    }
};
