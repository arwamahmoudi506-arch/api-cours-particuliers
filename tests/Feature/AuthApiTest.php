<?php

use App\Models\User;

it('issues a token that opens the protected routes', function () {
    User::factory()->create(['email' => 'leila@example.com']);

    $token = $this->postJson('/api/login', ['email' => 'leila@example.com', 'password' => 'password'])
        ->assertCreated()
        ->assertJsonPath('token_type', 'Bearer')
        ->json('token');

    $this->withToken($token)->postJson('/api/lecons', [])->assertUnprocessable();
});

it('refuses a wrong password with a neutral message', function () {
    User::factory()->create(['email' => 'leila@example.com']);

    $this->postJson('/api/login', ['email' => 'leila@example.com', 'password' => 'mauvais'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => 'Ces identifiants ne correspondent à aucun compte.']);
});

it('revokes the current token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api')->plainTextToken;

    $this->withToken($token)->postJson('/api/logout')->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});

it('refuses to log out without a token', function () {
    $this->postJson('/api/logout')->assertUnauthorized();
});
