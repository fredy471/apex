<?php

it('renders the fields required to submit a contact message', function () {
    $this->get(route('contact.create'))
        ->assertOk()
        ->assertSee('name="number"', false)
        ->assertSee('name="object"', false)
        ->assertDontSee('name="subject"', false);
});

it('stores a valid contact message and redirects with confirmation', function () {
    $contact = [
        'name' => 'Jean Dupont',
        'email' => 'jean@example.com',
        'number' => '0153540323',
        'object' => 'Question sur une formation',
        'message' => 'Je souhaite obtenir plus de renseignements.',
    ];

    $this->post(route('contact.store'), $contact)
        ->assertRedirectToRoute('contact.create')
        ->assertSessionHas('success', 'Votre message a bien été envoyé ! Merci');

    $this->assertDatabaseHas('contacts', $contact);
});

it('rejects a contact message missing required fields without creating a record', function () {
    $this->postJson(route('contact.store'), [])
        ->assertUnprocessable()
        ->assertInvalid(['name', 'email', 'number', 'object', 'message']);

    $this->assertDatabaseCount('contacts', 0);
});
