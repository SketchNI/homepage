<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('renders the index page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Index')
            ->has('links')
            ->has('theme.option')
            ->has('theme.value')
            ->has('search.option')
            ->has('search.value')
            ->has('weather')
        );
});

it('uses default settings when none are configured', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertInertia(fn (Assert $page) => $page
            ->component('Index')
            ->where('search.option', 'google')
            ->where('search.value', 'Google')
        );
});

it('automatically authenticates visitors by IP address', function () {
    auth()->logout();

    $this->withServerVariables([
        'REMOTE_ADDR' => '192.168.0.100',
    ])->followingRedirects()->get('/login')
        ->assertOk();

    $this->assertDatabaseHas('users', [
        'ip' => '192.168.0.100',
        'name' => 'User',
    ]);

    expect(auth()->check())->toBeTrue();
});
