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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producer_id')->constrained('producer_profiles')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('quantity_available', 10, 2);
            $table->enum('unit', ['kg', 'g', 'l', 'ml', 'pcs'])->default('pcs');
            $table->decimal('price_per_unit', 10, 2);
            $table->string('currency', 3)->default('Fbu');
            $table->decimal('minimum_order_quantity', 10, 2)->default(1);
            $table->string('quality_grade')->nullable();
            $table->date('harvest_date')->nullable();
            $table->date('available_from')->nullable();
            $table->date('available_until')->nullable();
            $table->string('province')->nullable();
            $table->string('commune')->nullable();
            $table->enum('status', ['disponible', 'indisponible'])->default('disponible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
