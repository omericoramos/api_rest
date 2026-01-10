<?php

use App\Models\RefreshToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can refresh and rotates refresh token', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    $tokens = loginTokens($this, $user, $password, 'web');

    $oldRefresh = $tokens['refresh'];
    $oldHash = hash('sha256', $oldRefresh);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $oldRefresh,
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

    expect($resp->json('data.auth.token_type'))->toBe('Bearer');
    expect($resp->json('data.auth.expires_in'))->toBeGreaterThan(0);
    expect($resp->json('data.auth.refresh_expires_in'))->toBeGreaterThan(0);

    $newRefresh = $resp->json('data.auth.refresh_token');
    expect($newRefresh)->toBeString()->not->toBe($oldRefresh);

    // antigo revogado
    $old = RefreshToken::query()->where('token_hash', $oldHash)->first();
    expect($old)->not->toBeNull();
    expect($old->revoked_at)->not->toBeNull();

    // novo criado e válido
    $this->assertDatabaseHas('refresh_tokens', [
        'user_id' => $user->id,
        'token_hash' => hash('sha256', $newRefresh),
        'device_name' => 'web',
        'revoked_at' => null,
    ]);
});

it('refresh replay fails with old refresh token after rotation (401)', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    $tokens = loginTokens($this, $user, $password, 'web');

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->postJson(api('auth/refresh'), [
        'refresh_token' => $tokens['refresh'],
        'device_name' => 'web',
    ])->assertOk();

    $replay = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $tokens['refresh'],
        'device_name' => 'web',
    ]);

    assertUnauthorizedApi($replay);
});

it('refresh fails with expired refresh token (401)', function () {

    $user = User::factory()->create();

    $plain = str_repeat('a', 64);

    RefreshToken::query()->create([
        'user_id' => $user->id,
        'token_hash' => hash('sha256', $plain),
        'device_name' => 'web',
        'expires_at' => now()->subMinute(),
        'revoked_at' => null,
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $plain,
        'device_name' => 'web',
    ]);

    assertUnauthorizedApi($resp);
});

it('refresh fails with revoked refresh token (401)', function () {

    $user = User::factory()->create();

    $plain = str_repeat('b', 64);

    RefreshToken::query()->create([
        'user_id' => $user->id,
        'token_hash' => hash('sha256', $plain),
        'device_name' => 'web',
        'expires_at' => now()->addDays(14),
        'revoked_at' => now(),
    ]);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $plain,
        'device_name' => 'web',
    ]);

    assertUnauthorizedApi($resp);
});

it('refresh fails when device_name mismatches (401)', function () {

    $user = User::factory()->create([
        'password' => bcrypt($password = 'password123'),
    ]);

    $tokens = loginTokens($this, $user, $password, 'web');

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp = $this->postJson(api('auth/refresh'), [
        'refresh_token' => $tokens['refresh'],
        'device_name' => 'mobile',
    ]);

    assertUnauthorizedApi($resp);
});

it('validates refresh request (422)', function () {

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $resp1 = $this->postJson(api('auth/refresh'), [
        'device_name' => 'web',
    ]);

    assertValidationApi($resp1, ['refresh_token']);

    $resp2 = $this->postJson(api('auth/refresh'), [
        'refresh_token' => str_repeat('x', 64),
    ]);

    assertValidationApi($resp2, ['device_name']);
});
