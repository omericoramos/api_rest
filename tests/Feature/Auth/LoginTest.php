<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
    expect($response->json('token.token'))->not->toBeNull();
    expect($response->json('token.token_type'))->toBe('Bearer');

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
    dd($login->json());
    $token = $login->json('token.token');

    $me = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getjson(api('me'));

    $me->assertOk();

    expect($me->json('data.id'))->toBe($user->id);
});
