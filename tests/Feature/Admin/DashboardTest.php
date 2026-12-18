<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

it('renders the admin dashboard when enrollment data is empty', function () {
    Role::findOrCreate('admin', 'web');
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)
        ->get(route('admin.dashboard'));

    $response->assertOk()
        ->assertSee('Tableau de bord Administrateur');
});
