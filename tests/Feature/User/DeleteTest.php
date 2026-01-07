<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('delete user success', function () {

    //Arrange 
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->deleteJson(api("/users/{$user->id}"));

    //Assert
    $response->assertNoContent();
    expect(User::find($user->id))->toBeNull();
});

it('returns 401 when user is not authenticated', function () {

    //Arrange 
    $user = User::factory()->create();

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->deleteJson(api("/users/{$user->id}"));

    //Assert
    $response->assertUnauthorized();
});

it('returns 404 when user does not exist', function () {

    Sanctum::actingAs(User::factory()->create());

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->deleteJson(api("/users/999"));

    //Assert
    $response->assertNotFound();
});

it('deletes only own user', function () {

    //Arrange 
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    Sanctum::actingAs($user1);

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->deleteJson(api("/users/{$user2->id}"));

    //Assert
    $response->assertForbidden();
    expect(User::find($user2->id))->not->toBeNull();
});

it('cannot delete and continue authenticated with the same token', function () {

    $user = User::factory()->create();
    $token = $user->createToken('test-token')->plainTextToken;

    expect(DB::table('personal_access_tokens')->where('tokenable_id', $user->id)->count())->toBe(1);

    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $this->withHeader('Authorization', "Bearer {$token}")
        ->deleteJson(api("/users/{$user->id}"))
        ->assertNoContent();

    expect(DB::table('personal_access_tokens')->where('tokenable_id', $user->id)->count())->toBe(0);

    app('auth')->forgetGuards();

    // token não autentica mais
    $this->withHeader('Authorization', "Bearer {$token}")
        ->getJson(api('/me'))
        ->assertUnauthorized();
});
