<?php

use App\Models\RegistrationRequest;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\User;
use Database\Seeders\ProductionDemoSeeder;
use Illuminate\Support\Facades\Hash;

test('production demo seeder creates a secure admin and public training data only once', function () {
    config([
        'app.bootstrap_admin.email' => 'admin@apex.test',
        'app.bootstrap_admin.password' => 'P@ssw0rd',
    ]);

    $this->seed(ProductionDemoSeeder::class);

    $this->get(route('formations.index'))
        ->assertOk()
        ->assertSee('/images/formations/developpement_web.jpg', false);

    foreach ([
        'Développement Web' => 'images/formations/developpement_web.jpg',
        'Marketing Digital' => 'images/formations/digital_marketing.jpg',
        'Design Graphique' => 'images/formations/pexels-medialensking-36788989.jpg',
        'Gestion de Projet' => 'images/formations/gestion_de_projet.jpg',
        'Bureautique' => 'images/formations/pexels-tima-miroshnichenko-6861089.jpg',
        'Entrepreneuriat' => 'images/formations/pexels-tima-miroshnichenko-6612234.jpg',
    ] as $title => $image) {
        expect(Training::where('title', $title)->value('image'))->toBe($image)
            ->and(is_file(public_path($image)))->toBeTrue();
    }

    Training::where('title', 'Développement Web')->update(['image' => null]);
    Training::where('title', 'Marketing Digital')->update([
        'image' => 'trainings/marketing-custom.jpg',
    ]);

    $this->seed(ProductionDemoSeeder::class);

    $admin = User::where('email', 'admin@apex.test')->firstOrFail();
    $webTraining = Training::where('title', 'Développement Web')->firstOrFail();

    expect(User::count())->toBe(1)
        ->and($admin->hasRole('admin'))->toBeTrue()
        ->and(Hash::check('P@ssw0rd', $admin->password))->toBeTrue()
        ->and(Training::count())->toBe(6)
        ->and(Training::whereHas('trainingSessions', fn ($query) => $query->available())->count())->toBe(6)
        ->and(Student::count())->toBe(0)
        ->and(Trainer::count())->toBe(0)
        ->and(RegistrationRequest::count())->toBe(0)
        ->and($webTraining->image)->toBe('images/formations/developpement_web.jpg')
        ->and(parse_url($webTraining->image_url, PHP_URL_PATH))->toBe('/images/formations/developpement_web.jpg')
        ->and(Training::where('title', 'Marketing Digital')->value('image'))->toBe('trainings/marketing-custom.jpg');
});
