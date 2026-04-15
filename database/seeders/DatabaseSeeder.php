<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agence;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. CRÉATION DES AGENCES (Colonnes : name, city, address)
        $agencesData = [
            ['name' => 'Siège Akwa', 'city' => 'Douala', 'address' => 'Boulevard de la Liberté', 'phone' => '233445566'],
            ['name' => 'Mvan Express', 'city' => 'Yaoundé', 'address' => 'Gare Routière Mvan', 'phone' => '222334455'],
            ['name' => 'Bafoussam Centre', 'city' => 'Bafoussam', 'address' => 'Marché A', 'phone' => '233112233'],
            ['name' => 'Garoua Nord', 'city' => 'Garoua', 'address' => 'Avenue Commerciale', 'phone' => '222001122'],
            ['name' => 'Kribi Port', 'city' => 'Kribi', 'address' => 'Zone Portuaire', 'phone' => '233998877'],
        ];

        foreach ($agencesData as $data) {
            Agence::create($data); 
        }

        // 2. CRÉATION DU COMPTE ADMIN (Directeur)
        User::create([
            'name' => 'Directeur Général — TRANSIT-EYE',
            'email' => 'admin@transit-eye.com',
            'password' => Hash::make('Admin@1234'),
            'role' => 'admin',
            'phone' => '670000000',
            'agency_id' => 1, 
        ]);

        // 3. CRÉATION DU COMPTE AGENT (Jean-Paul MBIDA)
        $agent = User::create([
            'name' => 'Jean-Paul MBIDA',
            'email' => 'agent@transit-eye.com',
            'password' => Hash::make('Agent@1234'),
            'role' => 'agent',
            'phone' => '690000001',
            'agency_id' => 2, 
        ]);

        // 4. CRÉATION DE COLIS DE TEST RÉALISTES
        Package::create([
            'code_suivi' => 'TE-' . strtoupper(Str::random(8)), // Génère un code unique
            'nom_expediteur' => 'Samuel Eto’o',
            'telephone_expediteur' => '677112233',
            'nom_destinataire' => 'Marie Ngono',
            'telephone_destinataire' => '699554433',
            'agence_depart' => 1, // Douala
            'agence_destination' => 2, // Yaoundé
            'type_colis' => 'Standard',
            'description' => 'Documents prioritaires',
            'poids' => 2.5,
            'prix' => 2500,
            'statut' => 'Livré',
            'user_id' => $agent->id,
            'date_envoi' => now(),
        ]);
        
        Package::create([
            'code_suivi' => 'TE-' . strtoupper(Str::random(8)),
            'nom_expediteur' => 'Tsayo Davila',
            'telephone_expediteur' => '672932126',
            'nom_destinataire' => 'Vanelle Minfo',
            'telephone_destinataire' => '690678933',
            'agence_depart' => 2, // Yaoundé
            'agence_destination' => 1, // Douala
            'type_colis' => 'Standard',
            'description' => 'Colis de chaussures',
            'poids' => 5.0,
            'prix' => 3000,
            'statut' => 'En attente',
            'user_id' => $agent->id,
            'date_envoi' => now(),
        ]);

        Package::create([
            'code_suivi' => 'TE-' . strtoupper(Str::random(8)),
            'nom_expediteur' => 'Kenne Amstron',
            'telephone_expediteur' => '670000000',
            'nom_destinataire' => 'Mr Steve Fasseu',
            'telephone_destinataire' => '699000111',
            'agence_depart' => 1,
            'agence_destination' => 5, // Kribi
            'type_colis' => 'Fragile',
            'description' => 'Matériel informatique',
            'poids' => 12.0,
            'prix' => 15000,
            'statut' => 'En cours',
            'user_id' => $agent->id,
            'date_envoi' => now(),
        ]);
    }
}