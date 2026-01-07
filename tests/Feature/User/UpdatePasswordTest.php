<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('updates user password when current password is valid', function () {

    //Arrange
    $user = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    Sanctum::actingAs($user);

    $payload = [
        'current_password' => 'oldpassword123',
        'password' => 'newpassword456',
        'password_confirmation' => 'newpassword456',
    ];

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->putJson(api("/users/{$user->id}/password"), $payload);
    $response->assertNoContent();

    //Assert
    $user->refresh();
    expect(Hash::check('newpassword456', $user->password))->toBeTrue();
    expect(Hash::check('oldpassword123', $user->password))->toBeFalse();
});

it('requires current_password', function () {
    $user = User::factory()->create(['password' => Hash::make('oldpassword123')]);
    Sanctum::actingAs($user);

    $payload = [
        'current_password' => '',
        'password' => 'newpassword456',
        'password_confirmation' => 'newpassword456',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->putJson(api("/users/{$user->id}/password"), $payload)
        ->assertUnprocessable()
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => ['current_password'],
        ]);
});

it('requires password confirmation to match', function () {
    $user = User::factory()->create(['password' => Hash::make('oldpassword123')]);
    Sanctum::actingAs($user);

    $payload = [
        'current_password' => 'oldpassword123',
        'password' => 'newpassword456',
        'password_confirmation' => 'differentpassword',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->putJson(api("/users/{$user->id}/password"), $payload)
        ->assertUnprocessable()
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => ['password'],
        ]);
});

it('rejects password update when current password is incorrect', function () {

    //Arrange
    $user = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    $payload = [
        'current_password' => 'wrongpassword',
        'password' => 'newpassword456',
        'password_confirmation' => 'newpassword456',
    ];

    Sanctum::actingAs($user);

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->putJson(api("/users/{$user->id}/password"), $payload);

    //Assert
    $response->assertUnprocessable()
        ->assertJsonStructure([
            'message',
            'error',
            'fields' => [
                'current_password',
            ],
        ]);

    $user->refresh();
    expect(Hash::check('oldpassword123', $user->password))->toBeTrue();
});

it('returns 404 when updating password for non-existing user', function () {

    $payload = [
        'current_password' => 'oldpassword123',
        'password' => 'newpassword456',
        'password_confirmation' => 'newpassword456',
    ];

    Sanctum::actingAs(User::factory()->create());

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->putJson(api("/users/999/password"), $payload)
        ->assertNotFound();
});

it('returns 401 when user is not authenticated', function () {

    $user = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    $payload = [
        'current_password' => 'oldpassword123',
        'password' => 'newpassword456',
        'password_confirmation' => 'newpassword456',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->putJson(api("/users/{$user->id}/password"), $payload)
        ->assertUnauthorized();
});

it('returns 403 when authenticated user tries to update another user password', function () {

    $user1 = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    $user2 = User::factory()->create([
        'password' => Hash::make('targetold123'),
    ]);

    Sanctum::actingAs($user1);

    $payload = [
        'current_password' => 'oldpassword123',
        'password' => 'newpassword456',
        'password_confirmation' => 'newpassword456',
    ];

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->putJson(api("/users/{$user2->id}/password"), $payload);

    $response->assertForbidden();

    $user2->refresh();
    expect(Hash::check('targetold123', $user2->password))->toBeTrue();
});
