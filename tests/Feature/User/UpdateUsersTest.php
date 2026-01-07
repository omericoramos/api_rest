<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('updates a user', function () {

    //Arrange
    $user = User::factory()->create();

    $payload = [
        'name' => 'Updated Name',
        'email' => 'new@example.com',
        'birthdate' => '1990-01-01',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->putJson(api("/users/{$user->id}"), $payload)
        ->assertOk()
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.name', $payload['name'])
        ->assertJsonPath('data.email', $payload['email']);

    expect($user->fresh()->name)->toBe($payload['name']);
    expect($user->fresh()->email)->toBe($payload['email']);
    expect($user->fresh()->birthdate?->format('Y-m-d'))->toBe($payload['birthdate']);
});

it('validates update payload', function () {

    //Arrange
    $user = User::factory()->create();

    $invalidPayload = [
        'name' => '',
        'email' => 'not-an-email',
        'birthdate' => 'invalid-date',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->putJson(api("/users/{$user->id}"), $invalidPayload);

    $response->assertUnprocessable()
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => [
                'name',
                'email',
                'birthdate',
            ],
        ]);
});

it('returns 404 when updating non-existing user', function () {

    $payload = [
        'name' => 'Name',
        'email' => 'email@example.com',
        'birthdate' => '1990-01-01',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->putJson(api("/users/999"), $payload)
        ->assertNotFound();
});

it('requires email to be unique except for the current user', function () {

    //Arrange 
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $payloadUser1 = [
        'name' => 'New Name',
        'email' => $user1->email,
        'birthdate' => '1990-01-01',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->putJson(api("/users/{$user2->id}"), $payloadUser1);

    $response->assertUnprocessable()
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => [
                'email',
            ],
        ]);

    $response = $this->putJson(api("/users/{$user1->id}"), $payloadUser1)
        ->assertOk();

    expect($user1->fresh()->name)->toBe($payloadUser1['name']);
    expect($user1->fresh()->email)->toBe($payloadUser1['email']);
});
