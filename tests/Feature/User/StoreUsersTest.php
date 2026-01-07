<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a new user and returns expected resource structure', function () {

    $userData =  User::factory()->make()->only(['name', 'email', 'birthdate', 'password']);
    $userData['password_confirmation'] = $userData['password'];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->postJson(api('users'), $userData);

    $response->assertCreated()
        ->assertExactJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'birthdate',
            ],
            'meta' => [
                'api_version',
            ],
        ])
        ->assertJsonPath('data.email', $userData['email']);

    $this->assertDatabaseHas('users', [
        'name' => $userData['name'],
        'email' => $userData['email'],
        'birthdate' => $userData['birthdate'],
    ]);
});

it('returns validation error when payload is invalid', function () {

    $invalidData = [
        'name' => '',
        'email' => 'invalid-email',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->postJson(api('users'), $invalidData);

    $response->assertStatus(422)
        ->assertJson([
            'message' => 'Validation failed.',
            'error'   => 'validation_error',
        ])
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => [
                'name',
                'email',
                'birthdate',
                'password',
            ],
        ]);
});

it('returns validation error when email is already taken', function () {

    //Arrange 
    $user1 = User::factory()->create();

    $user2 = User::factory()->make()->only(['name', 'email', 'birthdate', 'password']);
    $user2['password_confirmation'] = $user2['password'];
    $user2['email'] = $user1->email;

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->postJson(api('users'), $user2);

    //Assert
    $response->assertStatus(422)
        ->assertJson([
            'message' => 'Validation failed.',
            'error'   => 'validation_error',
        ])
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => [
                'email',
            ],
        ]);
});
