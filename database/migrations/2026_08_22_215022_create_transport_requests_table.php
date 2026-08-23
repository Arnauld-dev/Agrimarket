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
        Schema::create('transport_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('transporter_id')->nullable()->constrained('transporter_profiles')->nullOnDelete();
            $table->text('pickup_address');
            $table->string('pickup_province');
            $table->string('pickup_commune');
            $table->text('delivery_address');
            $table->string('delivery_province');
            $table->string('delivery_commune');
            $table->date('requested_date');
            $table->decimal('estimated_cost', 10, 2);
            $table->decimal('final_cost', 10, 2)->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_requests');
    }
};
