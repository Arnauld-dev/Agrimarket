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
        Schema::create('transport_vehicules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transporter_id')->constrained('transporter_profiles')->onDelete('cascade');
            $table->string('vehicle_type', 50);
            $table->string('registration_number', 20)->unique();
            $table->decimal('capacity', 10, 2);
            $table->string('capacity_unit', 20);
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_vehicules');
    }
};
