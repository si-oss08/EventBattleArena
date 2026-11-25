<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'));
});

test('administrators are redirected to the admin dashboard', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('admin.dashboard'));
});

test('participants are redirected to the participant dashboard', function () {
    $user = User::factory()->captain()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('peserta.dashboard'));
});
