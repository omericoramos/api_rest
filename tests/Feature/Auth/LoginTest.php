<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('can login a user', function () {

    //Arrange
    $user = User::factory()->create(
        [
            'email' => 'teste@example.com',
            'password' => bcrypt($password = 'mypassword'),
        ]
    );

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->postjson(api('login'), [
        'email' => $user->email,
        'password' => $password,
    ]);

    //Assert
    $response->assertOk();

    expect($response->json('data.id'))->toBe($user->id);
    expect($response->json('data.email'))->toBe($user->email);
    expect($response->json('auth.access_token'))->not->toBeNull();
    expect($response->json('auth.token_type'))->toBe('Bearer');

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'tokenable_type' => User::class,
        'name' => 'api-token',
    ]);
});

it('can access protected endpoint using bearer token', function () {

    $user = User::factory()->create(
        [
            'email' => 'teste1@example.com',
            'password' => bcrypt($password = 'mypassword'),
        ]
    );

     //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $login = $this->postjson(api('login'), [
        'email' => $user->email,
        'password' => $password,
    ]);

    //Assert
    $login->assertOk();
    $token = $login->json('auth.access_token');

    $me = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getjson(api('me'));

    $me->assertOk();

    expect($me->json('data.id'))->toBe($user->id);
});

it('fails login with invalid credentials', function () {
    app('auth')->forgetGuards();

    $user = User::factory()->create([
        'password' => Hash::make('secret123'),
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->postJson(api('login'), [
        'email' => $user->email,
        'password' => 'wrong123',
    ]);

    $response->assertStatus(422)
        ->assertExactJsonStructure([
            'message',
            'error',
            'fields' => ['email'],
        ]);

    expect($user->tokens()->count())->toBe(0);
});
