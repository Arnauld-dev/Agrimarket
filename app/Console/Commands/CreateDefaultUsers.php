<?php

namespace App\Console\Commands;

use App\Models\BuyerProfile;
use App\Models\ProducerProfile;
use App\Models\TransporterProfile;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateDefaultUsers extends Command
{
    protected $signature = 'app:create-users';
    protected $description = 'Créer ou réinitialiser les comptes par défaut pour chaque rôle';

    public function handle()
    {
        $this->info('Création des comptes utilisateurs par défaut...');

        // 1. Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@agrimarket.bi'],
            [
                'name' => 'Administrateur AgriMarket',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'phone' => '+257 79 000 001',
                'province' => 'Bujumbura Mairie',
                'commune' => 'Mukaza',
                'email_verified_at' => now(),
            ]
        );
        $this->info("✓ Admin: {$admin->email} (rôle: {$admin->role}) - Mot de passe: password");

        // 2. Producteur
        $producer = User::updateOrCreate(
            ['email' => 'producteur@agrimarket.bi'],
            [
                'name' => 'Jean Nkurunziza',
                'password' => Hash::make('password'),
                'role' => 'producer',
                'status' => 'active',
                'phone' => '+257 79 111 222',
                'province' => 'Ngozi',
                'commune' => 'Ngozi',
                'email_verified_at' => now(),
            ]
        );
        ProducerProfile::firstOrCreate(['user_id' => $producer->id], ['producer_type' => 'individual']);
        $this->info("✓ Producteur: {$producer->email} (rôle: {$producer->role}) - Mot de passe: password");

        // 3. Acheteur
        $buyer = User::updateOrCreate(
            ['email' => 'acheteur@agrimarket.bi'],
            [
                'name' => 'Aline Hakizimana',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'status' => 'active',
                'phone' => '+257 79 333 444',
                'province' => 'Bujumbura Mairie',
                'commune' => 'Rohero',
                'email_verified_at' => now(),
            ]
        );
        BuyerProfile::firstOrCreate(['user_id' => $buyer->id], ['buyer_type' => 'individual']);
        $this->info("✓ Acheteur: {$buyer->email} (rôle: {$buyer->role}) - Mot de passe: password");

        // 4. Transporteur
        $transporter = User::updateOrCreate(
            ['email' => 'transporteur@agrimarket.bi'],
            [
                'name' => 'Marius Nizigiyimana',
                'password' => Hash::make('password'),
                'role' => 'transporter',
                'status' => 'active',
                'phone' => '+257 79 555 666',
                'province' => 'Gitega',
                'commune' => 'Gitega',
                'email_verified_at' => now(),
            ]
        );
        TransporterProfile::firstOrCreate(['user_id' => $transporter->id]);
        $this->info("✓ Transporteur: {$transporter->email} (rôle: {$transporter->role}) - Mot de passe: password");

        $this->newLine();
        $this->info('Tous les comptes ont été créés et réinitialisés avec succès !');
        return Command::SUCCESS;
    }
}
