<?php

use App\Models\User;

test('pengguna dapat memperbarui nama dan email profilnya', function () {
    $user = User::factory()->create(['name' => 'Nama Lama', 'email' => 'lama@example.test']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Nama Baru',
        'email' => 'baru@example.test',
    ])->assertRedirect(route('profile.edit'));

    expect($user->fresh()->name)->toBe('Nama Baru')
        ->and($user->fresh()->email)->toBe('baru@example.test');
});

test('perubahan email mencabut status verifikasi', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'email-baru@example.test',
    ]);

    expect($user->fresh()->email_verified_at)->toBeNull();
});

test('email yang sudah digunakan pengguna lain ditolak', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => $other->email,
    ])->assertSessionHasErrors('email');

    expect($user->fresh()->email)->not->toBe($other->email);
});

test('penghapusan akun memerlukan kata sandi yang benar', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'kata-sandi-salah',
    ])->assertSessionHasErrors('password');

    expect($user->fresh())->not->toBeNull();
});

test('pengguna dapat menghapus akunnya dengan kata sandi yang benar', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'password',
    ])->assertRedirect('/');

    expect(User::query()->whereKey($user->id)->exists())->toBeFalse();
});
