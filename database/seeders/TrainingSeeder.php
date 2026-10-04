<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Training;
use App\Models\User;

class TrainingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $trainings = [
            [
                'title' => 'Développement Web',
                'description' => 'Apprenez à concevoir et développer des applications web modernes. vdfvfjv f fdjjvj vnreionreo vferoife ernv dfjvnjn fnenrn vrnrein enerin erngrgnr lwwpe v renj rejgn wpeofe ern',
                'price' => 150000,
            ],
            [
                'title' => 'Marketing Digital',
                'description' => 'Maîtrisez les fondamentaux du marketing digital. nfeffj efewi wdw dfvf oiu rir dfr lmm wow q iee fe e vfevern vinrein enowoitupwpeo ceorin dwin enon weqscee dnerng n',
                'price' => 100000,
            ],
            [
                'title' => 'Design Graphique',
                'description' => 'Découvrez les bases du design graphique et de la création visuelle. vdfvfjv f fdjjvj vnreionreo vferoife ernv dfjvnjn fnenrn vrnrein enerin erngrgnr lwwpe v renj rejgn wpeofe ern',
                'price' => 120000,
            ],
            [
                'title' => 'Gestion de Projet',
                'description' => 'Apprenez à organiser, planifier et piloter un projet. vdfvfjv f fdjjvj vnreionreo vferoife ernv dfjvnjn fnenrn vrnrein enerin erngrgnr lwwpe v renj rejgn wpeofe ern',
                'price' => 110000,
            ],
            [
                'title' => 'Bureautique',
                'description' => 'Maîtrisez les outils essentiels de la bureautique. xcvhf  vdfvtrio eighrogr feehriegr veigrgoeinnegnrg ergrgnre rurio erg uthton rtuhgerio gregug grnr thgr ergreon grgne',
                'price' => 75000,
            ],
            [
                'title' => 'Entrepreneuriat',
                'description' => 'Découvrez les bases de la création et de la gestion d’entreprise. vdfvfjv f fdjjvj vnreionreo vferoife ernv dfjvnjn fnenrn vrnrein enerin erngrgnr lwwpe v renj rejgn wpeofe ern',
                'price' => 130000,
            ],
        ];

        foreach ($trainings as $training) {
            Training::factory()->create([...$training, 'created_by'=> $admin->id]);
        }
    }
}
