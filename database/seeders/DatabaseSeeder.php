<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agency;
use App\Models\Agent;
use App\Models\Property;
use App\Models\Image;
use App\Models\Appointment;
use App\Models\Favorite;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Agencies
        $agencyNice = Agency::create([
            'name' => 'Immo Prestige Nice',
            'address' => '45 Promenade des Anglais, 06000 Nice',
            'phone' => '+33 4 93 00 11 22',
            'email' => 'nice@immo-prestige.com',
        ]);

        $agencyParis = Agency::create([
            'name' => 'Agence Paris Centre',
            'address' => '12 Rue de Rivoli, 75001 Paris',
            'phone' => '+33 1 42 00 33 44',
            'email' => 'paris@immo-prestige.com',
        ]);

        // 2. Create Users & Agents
        // Admin
        User::create([
            'name' => 'Directeur Immo',
            'email' => 'admin@immo.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Agent 1
        $userAgent1 = User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@immo.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
        $agent1 = Agent::create([
            'user_id' => $userAgent1->id,
            'agency_id' => $agencyNice->id,
            'phone' => '06 12 34 56 78',
        ]);

        // Agent 2
        $userAgent2 = User::create([
            'name' => 'Marie Martin',
            'email' => 'marie.martin@immo.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
        $agent2 = Agent::create([
            'user_id' => $userAgent2->id,
            'agency_id' => $agencyParis->id,
            'phone' => '06 98 76 54 32',
        ]);

        // Agent 3
        $userAgent3 = User::create([
            'name' => 'Pierre Bernard',
            'email' => 'pierre.bernard@immo.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
        $agent3 = Agent::create([
            'user_id' => $userAgent3->id,
            'agency_id' => $agencyNice->id,
            'phone' => '07 55 66 77 88',
        ]);

        // Clients
        $client1 = User::create([
            'name' => 'Alice Client',
            'email' => 'alice@immo.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        $client2 = User::create([
            'name' => 'Bob Client',
            'email' => 'bob@immo.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        $client3 = User::create([
            'name' => 'Charlie Client',
            'email' => 'charlie@immo.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        // Image files we created
        $imagePool = [
            'images/properties/luxury_villa.png',
            'images/properties/paris_apartment.png',
            'images/properties/modern_loft.png',
            'images/properties/country_house.png'
        ];

        // 3. Create 20 Properties
        // 10 in Nice area (around Nice, Villefranche-sur-mer, Antibes, Cannes)
        // 10 in Paris area (around Paris center, Boulogne, Saint-Denis, Versailles)
        $niceLocations = [
            ['title' => 'Villa Contemporaine vue mer', 'type' => 'maison', 'lat' => 43.7034, 'lng' => 7.2663, 'addr' => 'Nice Cimiez'],
            ['title' => 'Appartement de standing sur le Port', 'type' => 'appartement', 'lat' => 43.6961, 'lng' => 7.2854, 'addr' => 'Port de Nice'],
            ['title' => 'Duplex moderne avec terrasse', 'type' => 'appartement', 'lat' => 43.7102, 'lng' => 7.2620, 'addr' => 'Nice Libération'],
            ['title' => 'Maison provençale calme', 'type' => 'maison', 'lat' => 43.7215, 'lng' => 7.2891, 'addr' => 'Nice Gairaut'],
            ['title' => 'Studio étudiant proche Faculté', 'type' => 'appartement', 'lat' => 43.7190, 'lng' => 7.2421, 'addr' => 'Nice Valrose'],
            ['title' => 'Villa d\'exception à Villefranche', 'type' => 'maison', 'lat' => 43.7042, 'lng' => 7.3112, 'addr' => 'Villefranche-sur-Mer'],
            ['title' => 'Appartement 3 pièces à Antibes', 'type' => 'appartement', 'lat' => 43.5804, 'lng' => 7.1251, 'addr' => 'Antibes Centre'],
            ['title' => 'Penthouse moderne à Cannes', 'type' => 'appartement', 'lat' => 43.5513, 'lng' => 7.0128, 'addr' => 'La Croisette, Cannes'],
            ['title' => 'Maison de ville avec jardinet', 'type' => 'maison', 'lat' => 43.6601, 'lng' => 7.1472, 'addr' => 'Cagnes-sur-Mer'],
            ['title' => 'Terrain constructible avec vue dégagée', 'type' => 'terrain', 'lat' => 43.7381, 'lng' => 7.2140, 'addr' => 'Colomars'],
        ];

        $parisLocations = [
            ['title' => 'Appartement Haussmannien de prestige', 'type' => 'appartement', 'lat' => 48.8566, 'lng' => 2.3522, 'addr' => 'Paris Marais'],
            ['title' => 'Loft industriel rénové', 'type' => 'appartement', 'lat' => 48.8712, 'lng' => 2.3789, 'addr' => 'Paris Belleville'],
            ['title' => 'Studio cosy avec vue Tour Eiffel', 'type' => 'appartement', 'lat' => 48.8584, 'lng' => 2.2945, 'addr' => 'Paris 7ème'],
            ['title' => 'Appartement familial 4 pièces', 'type' => 'appartement', 'lat' => 48.8412, 'lng' => 2.2534, 'addr' => 'Boulogne-Billancourt'],
            ['title' => 'Maison d\'architecte avec piscine', 'type' => 'maison', 'lat' => 48.8049, 'lng' => 2.1301, 'addr' => 'Versailles'],
            ['title' => 'Bureaux équipés en plein centre', 'type' => 'bureau', 'lat' => 48.8689, 'lng' => 2.3340, 'addr' => 'Paris Opéra'],
            ['title' => 'Appartement lumineux canal de l\'Ourcq', 'type' => 'appartement', 'lat' => 48.8920, 'lng' => 2.3850, 'addr' => 'Paris 19ème'],
            ['title' => 'Maison moderne en banlieue calme', 'type' => 'maison', 'lat' => 48.9362, 'lng' => 2.3574, 'addr' => 'Saint-Denis'],
            ['title' => 'Duplex avec rooftop aménagé', 'type' => 'appartement', 'lat' => 48.8291, 'lng' => 2.3210, 'addr' => 'Paris 14ème'],
            ['title' => 'Local commercial sur rue passante', 'type' => 'bureau', 'lat' => 48.8540, 'lng' => 2.3450, 'addr' => 'Paris Châtelet'],
        ];

        $agents = [$agent1, $agent2, $agent3];
        $allProperties = [];

        // Seed Nice properties
        foreach ($niceLocations as $i => $loc) {
            $agent = $agents[$i % 3];
            $txType = ($i % 2 === 0) ? 'vente' : 'location';
            $price = ($txType === 'vente') ? rand(300000, 1500000) : rand(800, 3500);
            $surface = rand(35, 280);

            $prop = Property::create([
                'agent_id' => $agent->id,
                'title' => $loc['title'],
                'description' => "Superbe opportunité à " . $loc['addr'] . ". Ce bien de type " . $loc['type'] . " offre des prestations de qualité supérieure dans un quartier très recherché. Proche de toutes commodités.",
                'type' => $loc['type'],
                'type_transaction' => $txType,
                'price' => $price,
                'surface' => $surface,
                'latitude' => $loc['lat'],
                'longitude' => $loc['lng'],
                'address' => $loc['addr'] . ", France",
                'status' => 'active',
            ]);

            // Add Images
            Image::create([
                'property_id' => $prop->id,
                'path' => $imagePool[$i % count($imagePool)],
                'is_primary' => true,
            ]);

            // Second optional image
            if (rand(0, 1)) {
                Image::create([
                    'property_id' => $prop->id,
                    'path' => $imagePool[($i + 1) % count($imagePool)],
                    'is_primary' => false,
                ]);
            }

            $allProperties[] = $prop;
        }

        // Seed Paris properties
        foreach ($parisLocations as $i => $loc) {
            $agent = $agents[($i + 1) % 3]; // rotate agents
            $txType = ($i % 2 === 0) ? 'vente' : 'location';
            $price = ($txType === 'vente') ? rand(400000, 2500000) : rand(1000, 5000);
            $surface = rand(25, 200);

            $prop = Property::create([
                'agent_id' => $agent->id,
                'title' => $loc['title'],
                'description' => "Magnifique bien à " . $loc['addr'] . ". Situé au cœur de la métropole, ce bien de type " . $loc['type'] . " dispose de tout le confort moderne avec une vue imprenable.",
                'type' => $loc['type'],
                'type_transaction' => $txType,
                'price' => $price,
                'surface' => $surface,
                'latitude' => $loc['lat'],
                'longitude' => $loc['lng'],
                'address' => $loc['addr'] . ", France",
                'status' => 'active',
            ]);

            // Add Images
            Image::create([
                'property_id' => $prop->id,
                'path' => $imagePool[($i + 2) % count($imagePool)],
                'is_primary' => true,
            ]);

            // Second optional image
            if (rand(0, 1)) {
                Image::create([
                    'property_id' => $prop->id,
                    'path' => $imagePool[($i + 3) % count($imagePool)],
                    'is_primary' => false,
                ]);
            }

            $allProperties[] = $prop;
        }

        // 4. Seed Appointments
        $clients = [$client1, $client2, $client3];
        foreach ($allProperties as $i => $prop) {
            if ($i % 4 === 0) {
                // Request a visit
                Appointment::create([
                    'property_id' => $prop->id,
                    'client_id' => $clients[$i % 3]->id,
                    'appointment_date' => Carbon::now()->addDays(rand(1, 14))->setTime(rand(9, 17), 0, 0),
                    'status' => ($i % 8 === 0) ? 'confirmed' : 'pending',
                    'message' => "Bonjour, je serais vivement intéressé par une visite de ce bien la semaine prochaine. Merci !",
                ]);
            }

            if ($i % 3 === 0) {
                // Add to favorites
                Favorite::create([
                    'user_id' => $clients[rand(0, 2)]->id,
                    'property_id' => $prop->id,
                ]);
            }
        }
    }
}
