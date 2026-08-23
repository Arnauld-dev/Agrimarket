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
        Schema::create('production_lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained('farms')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('producer_id')->constrained('producer_profiles')->onDelete('cascade');
            $table->string('lot_number')->unique();
            $table->decimal('quantity', 10, 2);
            $table->string('unit');
            $table->date('production_date');
            $table->date('harvest_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->enum('quality_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status', ['available', 'sold', 'reserved'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_lots');
    }
};
