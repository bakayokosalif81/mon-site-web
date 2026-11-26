<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création du compte administrateur
        $admin = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@monsite.local',
            'password' => 'admin12345',
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Création d'un utilisateur de test
        User::factory()->create([
            'name' => 'Visiteur Test',
            'email' => 'visiteur@example.com',
        ]);

        // Quelques produits de démonstration
        $products = [
            [
                'title' => 'GestionPro',
                'category' => 'logiciel',
                'version' => '1.0.0',
                'description' => 'Logiciel de gestion de projets tout-en-un pour les équipes de toutes tailles.',
                'content' => 'GestionPro vous permet de planifier, suivre et livrer vos projets avec une interface intuitive. Fonctionnalités : tableau de bord, tâches, calendrier, facturation.',
                'download_link' => '#',
                'demo_link' => '#',
            ],
            [
                'title' => 'FacturaEasy',
                'category' => 'logiciel',
                'version' => '2.3.1',
                'description' => 'Solution complète de facturation et de gestion commerciale.',
                'content' => 'FacturaEasy simplifie votre comptabilité : création de devis et factures, suivi des paiements, relances automatiques, export comptable.',
                'download_link' => '#',
                'demo_link' => '#',
            ],
            [
                'title' => 'WebMonitor',
                'category' => 'outil',
                'version' => '0.9.5',
                'description' => 'Outil de surveillance de sites web en temps réel.',
                'content' => 'WebMonitor vérifie la disponibilité de vos sites, mesure les temps de réponse et vous alerte en cas de panne. Tableaux de bord et rapports détaillés inclus.',
                'download_link' => '#',
                'demo_link' => '#',
            ],
        ];

        foreach ($products as $data) {
            Product::create([
                'user_id' => $admin->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'category' => $data['category'],
                'version' => $data['version'],
                'description' => $data['description'],
                'content' => $data['content'],
                'download_link' => $data['download_link'],
                'demo_link' => $data['demo_link'],
                'is_published' => true,
            ]);
        }
    }
}
