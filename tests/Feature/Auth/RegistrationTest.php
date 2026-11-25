<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('email yang sudah terdaftar ditolak saat registrasi', function () {
    User::factory()->create(['email' => 'sudah@example.test']);

    $this->post(route('register.store'), [
        'name' => 'Pendaftar Duplikat',
        'email' => 'sudah@example.test',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('email');

    expect(User::query()->where('email', 'sudah@example.test')->count())->toBe(1);
});

test('kata sandi pengguna disimpan sebagai hash', function () {
    $this->post(route('register.store'), [
        'name' => 'Pendaftar Aman',
        'email' => 'aman@example.test',
        'password' => 'rahasia-kuat',
        'password_confirmation' => 'rahasia-kuat',
    ]);

    $user = User::query()->where('email', 'aman@example.test')->firstOrFail();

    expect($user->password)->not->toBe('rahasia-kuat')
        ->and(Hash::check('rahasia-kuat', $user->password))->toBeTrue();
});
