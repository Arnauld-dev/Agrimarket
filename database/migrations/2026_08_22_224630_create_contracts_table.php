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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('buyer_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('quantity_required', 10, 2);
            $table->string('unit', 20);
            $table->decimal('target_price', 10, 2)->nullable();
            $table->string('currency', 3)->default('Fbu');
            $table->string('delivery_province');
            $table->string('delivery_commune');
            $table->date('start_date');
            $table->date('deadline');
            $table->enum('status', ['draft', 'open', 'closed', 'cancelled'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
