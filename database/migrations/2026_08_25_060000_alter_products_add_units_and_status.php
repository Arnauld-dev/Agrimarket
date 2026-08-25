<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Étendre l'ENUM unit : ajouter tonne, sac, unite
        DB::statement("ALTER TABLE products MODIFY COLUMN unit ENUM('kg','g','l','ml','pcs','tonne','sac','unite') DEFAULT 'pcs'");

        // Étendre l'ENUM status : ajouter sold_out
        DB::statement("ALTER TABLE products MODIFY COLUMN status ENUM('disponible','indisponible','sold_out') DEFAULT 'disponible'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE products MODIFY COLUMN unit ENUM('kg','g','l','ml','pcs') DEFAULT 'pcs'");
        DB::statement("ALTER TABLE products MODIFY COLUMN status ENUM('disponible','indisponible') DEFAULT 'disponible'");
    }
};
