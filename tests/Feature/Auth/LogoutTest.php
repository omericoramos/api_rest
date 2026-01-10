<?php

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('logs out revoking current access token and provided refresh token', function () {
    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $login = $this->postJson(api('auth/login'), [
        'email' => $user->email,
        'password' => $password,
        'device_name' => 'web',
    ])->assertOk();

    $accessToken = $login->json('data.auth.access_token');
    $refreshPlain = $login->json('data.auth.refresh_token');

    expect($accessToken)->toBeString()->not->toBeEmpty();
    expect($refreshPlain)->toBeString()->not->toBeEmpty();

    // pré-condição: 1 access token criado
    expect($user->fresh()->tokens()->count())->toBe(1);

    $logout = $this->withHeader('Authorization', 'Bearer ' . $accessToken)
        ->postJson(api('auth/logout'), [
            'refresh_token' => $refreshPlain,
        ]);

    $logout->assertNoContent();

    // access token revogado
    expect($user->fresh()->tokens()->count())->toBe(0);

    // refresh token revogado (revoked_at preenchido)
    $refreshHash = hash('sha256', $refreshPlain);
    $rt = RefreshToken::query()->where('token_hash', $refreshHash)->first();

    expect($rt)->not->toBeNull();
    expect($rt->revoked_at)->not->toBeNull();
});

it('logs out from all devices revoking all access tokens and all refresh tokens', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $login = $this->postJson(api('auth/login'), [
        'email' => $user->email,
        'password' => $password,
        'device_name' => 'web',
    ])->assertOk();

    $accessToken = $login->json('data.auth.access_token');

    // cria token extra (simula outro device)
    $user->createToken('other-token');

    // cria refresh token extra (simula outro device)
    RefreshToken::query()->create([
        'user_id' => $user->id,
        'token_hash' => hash('sha256', str_repeat('x', 64)),
        'device_name' => 'mobile',
        'expires_at' => now()->addDays(14),
        'revoked_at' => null,
    ]);

    expect($user->fresh()->tokens()->count())->toBe(2);
    expect($user->fresh()->refreshTokens()->valid()->count())->toBe(2);

    $logoutAll = $this->withHeader('Authorization', 'Bearer ' . $accessToken)
        ->postJson(api('auth/logout-all'));

    $logoutAll->assertNoContent();

    expect($user->fresh()->tokens()->count())->toBe(0);
    expect($user->fresh()->refreshTokens()->valid()->count())->toBe(0);
});

it('fails logout when not authenticated (401 api pattern)', function () {
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $logout = $this->postJson(api('auth/logout'));

    $logout->assertStatus(401)
        ->assertJson([
            'message' => 'Unauthenticated.',
            'error' => 'unauthorized',
        ]);
});
