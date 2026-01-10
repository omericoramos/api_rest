<?php

/*
|--------------------------------------------------------------------------
| Helpers locais
|--------------------------------------------------------------------------
*/

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('refresh endpoint is public (does not require Authorization header)', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    $tokens = loginTokens($this, $user, $password, 'web');

    // Sem Authorization header
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $tokens['refresh'],
        'device_name' => 'web',
    ]);

    $resp->assertOk()
        ->assertJsonStructure([
            'data' => [
                'auth' => [
                    'access_token',
                    'token_type',
                    'expires_in',
                    'refresh_token',
                    'refresh_expires_in',
                ],
            ],
        ]);
});

it('each refresh issues a new access token', function () {
    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    $tokens = loginTokens($this, $user, $password, 'web');
    
    // Primeiro refresh
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp1 = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $tokens['refresh'],
        'device_name' => 'web',
    ])->assertOk();

    $access1  = $resp1->json('data.auth.access_token');
    $refresh2 = $resp1->json('data.auth.refresh_token');

    // Segundo refresh (com o refresh rotacionado)
    $resp2 = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $refresh2,
        'device_name' => 'web',
    ])->assertOk();

    $access2 = $resp2->json('data.auth.access_token');

    expect($access1)->toBeString()->not->toBeEmpty();
    expect($access2)->toBeString()->not->toBeEmpty();
    expect($access2)->not->toBe($access1);
});

it('logout-all fails when not authenticated (401)', function () {
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp = $this->postJson(api('auth/logout-all'));

    assertUnauthorizedApi($resp);
});

it('logout revokes only provided refresh token and keeps other device refresh valid', function () {
    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    // Login WEB
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $loginWeb = $this->postJson(api('auth/login'), [
        'email' => $user->email,
        'password' => $password,
        'device_name' => 'web',
    ])->assertOk();

    $accessWeb  = $loginWeb->json('data.auth.access_token');
    $refreshWeb = $loginWeb->json('data.auth.refresh_token');

    // Refresh MOBILE (manual)
    $refreshMobilePlain = str_repeat('m', 64);

    RefreshToken::query()->create([
        'user_id' => $user->id,
        'token_hash' => hash('sha256', $refreshMobilePlain),
        'device_name' => 'mobile',
        'expires_at' => now()->addDays(14),
        'revoked_at' => null,
    ]);

    expect($user->refreshTokens()->valid()->count())->toBe(2);

    // Logout apenas do refresh WEB
    $this->withHeader('Authorization', 'Bearer ' . $accessWeb)
        ->postJson(api('auth/logout'), [
            'refresh_token' => $refreshWeb,
        ])
        ->assertNoContent();

    $webHash    = hash('sha256', $refreshWeb);
    $mobileHash = hash('sha256', $refreshMobilePlain);

    $web    = RefreshToken::where('token_hash', $webHash)->first();
    $mobile = RefreshToken::where('token_hash', $mobileHash)->first();

    expect($web)->not->toBeNull();
    expect($mobile)->not->toBeNull();

    expect($web->revoked_at)->not->toBeNull(); // revogado
    expect($mobile->revoked_at)->toBeNull();   // continua válido
});

it('validates refresh request (422)', function () {
    // sem nada
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp1 = $this->postJson(api('auth/refresh'), []);
    assertValidationApi($resp1, ['refresh_token', 'device_name']);

    // sem device_name
    $resp2 = $this->postJson(api('auth/refresh'), [
        'refresh_token' => str_repeat('x', 64),
    ]);
    assertValidationApi($resp2, ['device_name']);

    // refresh_token curto
    $resp3 = $this->postJson(api('auth/refresh'), [
        'refresh_token' => 'short',
        'device_name' => 'web',
    ]);
    assertValidationApi($resp3, ['refresh_token']);
});
