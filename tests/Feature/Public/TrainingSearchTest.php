<?php

use App\Models\Training;
use App\Models\TrainingSession;

it('shows only title matches when an exact training title phrase is found', function () {
    $this->freezeTime();

    $webTraining = Training::factory()->create([
        'title' => 'Développement Web',
    ]);
    TrainingSession::factory()->for($webTraining)->enCours()->create([
        'trainer_id' => null,
        'max_participants' => 10,
    ]);

    $marketingTraining = Training::factory()->create([
        'title' => 'Marketing Digital',
        'description' => 'Formation sur le développement web et ses outils.',
    ]);
    TrainingSession::factory()->for($marketingTraining)->enCours()->create([
        'trainer_id' => null,
        'max_participants' => 10,
    ]);

    $this->get(route('formations.index', ['search' => 'developpement web']))
        ->assertOk()
        ->assertSee('href="'.route('formations.show', $webTraining).'"', false)
        ->assertDontSee('href="'.route('formations.show', $marketingTraining).'"', false)
        ->assertDontSeeText('Aucune correspondance exacte dans les titres.');
});

it('shows related training when no full title phrase matches the search', function () {
    $this->freezeTime();

    $relatedTraining = Training::factory()->create([
        'title' => 'Développement Web',
    ]);
    $relatedTraining->objectives()->create([
        'title' => 'Créer des applications avec Laravel',
        'order' => 1,
    ]);
    TrainingSession::factory()->for($relatedTraining)->enCours()->create([
        'trainer_id' => null,
        'max_participants' => 10,
    ]);

    $unrelatedTraining = Training::factory()->create([
        'title' => 'Marketing Digital',
        'description' => 'Concevoir des campagnes de communication.',
    ]);
    TrainingSession::factory()->for($unrelatedTraining)->enCours()->create([
        'trainer_id' => null,
        'max_participants' => 10,
    ]);

    $this->get(route('formations.index', ['search' => 'applications Laravel']))
        ->assertOk()
        ->assertSee('href="'.route('formations.show', $relatedTraining).'"', false)
        ->assertDontSee('href="'.route('formations.show', $unrelatedTraining).'"', false)
        ->assertSeeText('Aucune correspondance exacte dans les titres. Voici les formations les plus liées à votre recherche.');
});

it('shows a search-specific empty state when no title or keyword matches', function () {
    $this->get(route('formations.index', ['search' => 'astrophysique'])
    )
        ->assertOk()
        ->assertSeeText('Aucune formation ne correspond à ces mots-clés.')
        ->assertDontSeeText('Aucune session de formation n\'est disponible pour le moment.');
});
