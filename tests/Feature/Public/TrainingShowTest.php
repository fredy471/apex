<?php

use App\Models\Training;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\Storage;

it('renders the stored training image on the public detail page', function () {
    Storage::fake('public', ['url' => 'https://apex.test/storage']);
    Storage::disk('public')->put('trainings/web-development.png', 'image content');

    $training = Training::factory()->create([
        'title' => 'Développement Web',
        'image' => 'trainings/web-development.png',
    ]);

    $response = $this->get(route('formations.show', $training));

    $response->assertOk()
        ->assertSee('src="https://apex.test/storage/trainings/web-development.png"', false)
        ->assertSee('alt="Développement Web"', false);
});

it('renders the stored training image on the home page and formation list', function () {
    $this->freezeTime();
    Storage::fake('public', ['url' => 'https://apex.test/storage']);
    Storage::disk('public')->put('trainings/web-development.png', 'image content');

    $training = Training::factory()->create([
        'title' => 'Développement Web',
        'image' => 'trainings/web-development.png',
    ]);

    TrainingSession::factory()->for($training)->create([
        'trainer_id' => null,
        'start_date' => now(),
        'end_date' => now()->addMonth(),
        'max_participants' => 10,
        'status' => 'en_cours',
    ]);

    $this->get(route('public.home'))
        ->assertOk()
        ->assertSee('src="https://apex.test/storage/trainings/web-development.png"', false);

    $this->get(route('formations.index'))
        ->assertOk()
        ->assertSee('src="https://apex.test/storage/trainings/web-development.png"', false);
});
