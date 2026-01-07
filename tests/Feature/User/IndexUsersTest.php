<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('list users with expected resource structure', function () {

    // Arrange
    User::factory()->count(5)->create(); // cria os usuários de teste

    // Act
    /** @var \Illuminate\Foundation\Testing\TestCase $this */
    $response = $this->getJson(api('users')); // chama a rota de listagem de usuários

    // Assert
    $response->assertOk() // verifica se a resposta foi bem sucedida
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'birthdate',
                ]
            ]
        ]);
});
