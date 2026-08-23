<?php

namespace Database\Seeders;

use App\Models\BuyerProfile;
use App\Models\Category;
use App\Models\ProducerProfile;
use App\Models\TransporterProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Administrateur
        User::updateOrCreate(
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

        // 5. Catégories par défaut
        $categories = [
            ['name' => 'Céréales', 'slug' => 'cereales', 'description' => 'Maïs, riz, sorgho, blé.', 'status' => 'active'],
            ['name' => 'Légumineuses', 'slug' => 'legumineuses', 'description' => 'Haricots, petits pois, soja, arachides.', 'status' => 'active'],
            ['name' => 'Fruits', 'slug' => 'fruits', 'description' => 'Bananes, avocats, mangues, ananas, agrumes.', 'status' => 'active'],
            ['name' => 'Légumes', 'slug' => 'legumes', 'description' => 'Tomates, oignons, choux, carottes, aubergines.', 'status' => 'active'],
            ['name' => 'Tubercules', 'slug' => 'tubercules', 'description' => 'Pommes de terre, manioc, patates douces, ignames.', 'status' => 'active'],
            ['name' => 'Café', 'slug' => 'cafe', 'description' => 'Café arabica, café cerise et parche.', 'status' => 'active'],
            ['name' => 'Thé', 'slug' => 'the', 'description' => 'Feuilles de thé noir et thé vert du Burundi.', 'status' => 'active'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
