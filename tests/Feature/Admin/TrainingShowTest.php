<?php

use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

it('renders a static training image on the admin training detail page', function () {
    Role::findOrCreate('admin', 'web');
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $training = Training::factory()->create([
        'title' => 'Développement Web',
        'image' => 'images/formations/developpement_web.jpg',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.trainings.show', $training))
        ->assertOk()
        ->assertSee('src="'.asset('images/formations/developpement_web.jpg').'"', false)
        ->assertSee('alt="Développement Web"', false);
});

it('renders a stored training upload on the admin training detail page', function () {
    Role::findOrCreate('admin', 'web');
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    Storage::fake('public', ['url' => 'https://apex.test/storage']);
    Storage::disk('public')->put('trainings/web-development.png', 'image content');
    $training = Training::factory()->create([
        'title' => 'Développement Web',
        'image' => 'trainings/web-development.png',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.trainings.show', $training))
        ->assertOk()
        ->assertSee('src="https://apex.test/storage/trainings/web-development.png"', false)
        ->assertSee('alt="Développement Web"', false);
});

it('renders the training SVG when the stored image is missing on the admin detail page', function () {
    Role::findOrCreate('admin', 'web');
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    Storage::fake('public');
    $training = Training::factory()->create([
        'title' => 'Développement Web',
        'image' => 'trainings/missing-image.png',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.trainings.show', $training))
        ->assertOk()
        ->assertSee('aria-label="Image de formation indisponible"', false)
        ->assertSee('d="M22 10v6M2 10l10-5 10 5-10 5z"', false)
        ->assertDontSee('src="http://localhost/storage/trainings/missing-image.png"', false);
});
