<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Étendre l'ENUM status : ajouter in_transit, delivered, cancelled
        DB::statement("ALTER TABLE transport_requests MODIFY COLUMN status ENUM('pending','accepted','rejected','in_transit','delivered','cancelled') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE transport_requests MODIFY COLUMN status ENUM('pending','accepted','rejected') DEFAULT 'pending'");
    }
};
