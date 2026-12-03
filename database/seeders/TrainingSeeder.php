<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')
            ->firstOrFail();

        $trainings = [
            [
                'title' => 'Développement Web',
                'description' => 'Apprenez à concevoir et développer des applications web modernes.',
                'price' => 150000,
                'objectives' => [
                    'Maîtriser HTML5, CSS3 et JavaScript.',
                    'Concevoir des interfaces responsives et accessibles.',
                    'Développer des applications avec Laravel et découvrir React.',
                ],
            ],
            [
                'title' => 'Marketing Digital',
                'description' => 'Maîtrisez les fondamentaux du marketing digital.',
                'price' => 100000,
                'objectives' => [
                    'Identifier les cibles et analyser la concurrence.',
                    'Élaborer une stratégie de marketing digital.',
                    'Mesurer les performances des campagnes numériques.',
                ],
            ],
            [
                'title' => 'Design Graphique',
                'description' => 'Découvrez les bases du design graphique et de la création visuelle.',
                'price' => 120000,
                'objectives' => [
                    'Maîtriser les principes de composition visuelle.',
                    'Associer les couleurs et choisir les typographies.',
                    'Créer des supports de communication visuelle.',
                ],
            ],
            [
                'title' => 'Gestion de Projet',
                'description' => 'Apprenez à organiser, planifier et piloter un projet.',
                'price' => 110000,
                'objectives' => [
                    'Définir les objectifs et le périmètre d’un projet.',
                    'Planifier les tâches et gérer les ressources.',
                    'Suivre les délais, les coûts et les risques.',
                ],
            ],
            [
                'title' => 'Bureautique',
                'description' => 'Maîtrisez les outils essentiels de la bureautique.',
                'price' => 75000,
                'objectives' => [
                    'Rédiger et mettre en forme des documents.',
                    'Créer des tableaux et utiliser les formules courantes.',
                    'Concevoir des présentations professionnelles.',
                ],
            ],
            [
                'title' => 'Entrepreneuriat',
                'description' => 'Découvrez les bases de la création et de la gestion d’entreprise.',
                'price' => 130000,
                'objectives' => [
                    'Identifier une opportunité entrepreneuriale.',
                    'Élaborer un modèle économique et un plan d’affaires.',
                    'Comprendre les bases de la gestion financière.',
                ],
            ],
        ];

        DB::transaction(function () use ($trainings, $admin) {
            foreach ($trainings as $item) {
                $objectives = $item['objectives'];

                unset($item['objectives']);

                $training = Training::factory()->create([
                    ...$item,
                    'created_by' => $admin->id,
                ]);

                foreach ($objectives as $index => $title) {
                    $training->objectives()->create([
                        'title' => $title,
                        'order' => $index + 1,
                    ]);
                }
            }
        });
    }
}

