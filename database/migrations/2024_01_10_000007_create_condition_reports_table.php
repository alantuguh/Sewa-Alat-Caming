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
        Schema::create('condition_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->foreignId('equipment_id')->constrained()->restrictOnDelete();
            $table->enum('equipment_condition', ['good', 'damaged', 'lost']);
            $table->unsignedInteger('qty')->default(1);
            $table->text('note')->nullable();
            $table->unsignedInteger('replacement_fee')->default(0);
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('condition_reports');
    }
};
