<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('show a user details with expected resource structure', function () {

    //Arrange
    $user = User::factory()->create();
    
    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->getJson(api('users/' . $user->id));

    //Assert
    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'birthdate',
            ],
            'meta' => [
                'api_version',
            ],
        ]);
});

it('return not found when user does not exist', function () {

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->getJson(api('users/9999'));

    //Assert
    $response->assertNotFound()
        ->assertExactJson([
            'message' => 'Resource not found.',
            'error' => 'not_found',
        ]);
});

it('returns endpoint not found when the route is incorrect', function () {

    //Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->getJson(api('user/9999'));

    $response->assertNotFound()
        ->assertExactJson([
            'message' => 'Endpoint not found.',
            'error' => 'endpoint_not_found'
        ]);
});
