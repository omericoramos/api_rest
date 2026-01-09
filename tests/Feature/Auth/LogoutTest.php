<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('logs out revoking current token', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $login = $this->postjson(api('login'), [
        'email' => $user->email,
        'password' => $password,
    ]);

    $login->assertOk();

    $token = $login->json('auth.access_token');
    expect($token)->not->toBeNull();

    $logout = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postjson(api('auth/logout'));

    $logout->assertNoContent();
    expect($user->fresh()->tokens()->count())->toBe(0);
});

it('logs out from all devices revoking all tokens', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $login = $this->postjson(api('login'), [
        'email' => $user->email,
        'password' => $password,
    ]);

    $login->assertOk();

    $token = $login->json('auth.access_token');
    $user->createToken('other-token')->plainTextToken; // Create an additional token to test logout all

    expect($user->tokens()->count())->toBe(2);

    $logout = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postjson(api('auth/logout-all'));

    $logout->assertNoContent();
    expect($user->fresh()->tokens()->count())->toBe(0);
});

it('fails logout when not authenticated', function () {

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $logout = $this->postjson(api('auth/logout'));

    $logout->assertUnauthorized();
});
