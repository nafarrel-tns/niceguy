<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_sectors', function (Blueprint $table) {
            $table->id();
            $table->string('sector_name')->unique();
            $table->text('description')->nullable();
            $table->decimal('total_allocated_budget', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_sectors');
    }
};
