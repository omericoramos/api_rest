<?php

use App\Models\User;
use Illuminate\Testing\TestResponse;

function loginTokens($test, User $user, string $password, string $device = 'web'): array
{
    $resp = $test->postJson(api('auth/login'), [
        'email' => $user->email,
        'password' => $password,
        'device_name' => $device,
    ])->assertOk();

    return [
        'access' => $resp->json('data.auth.access_token'),
        'refresh' => $resp->json('data.auth.refresh_token'),
        'device' => $device,
    ];
}

function assertUnauthorizedApi(TestResponse $response): void
{
    $response->assertStatus(401)->assertJson([
        'message' => 'Unauthenticated.',
        'error'   => 'unauthorized',
    ]);
}

function assertValidationApi(TestResponse $response, array $fields): void
{
    $response->assertStatus(422)->assertJson([
        'message' => 'Validation failed.',
        'error'   => 'validation_error',
    ]);

    foreach ($fields as $field) {
        $response->assertJsonStructure([
            'fields' => [$field],
        ]);
    }
}
