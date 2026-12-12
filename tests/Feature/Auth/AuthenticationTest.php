<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen with username', function () {
    $user = User::factory()->create(['role' => 'Cashier', 'username' => 'kasirtest']);

    $response = $this->post('/login', [
        'username' => 'kasirtest',
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('cashier.index', absolute: false));
});

test('users can not authenticate with invalid password and get password salah message', function () {
    $user = User::factory()->create(['username' => 'kasirtest2']);

    $response = $this->post('/login', [
        'username' => 'kasirtest2',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors(['username' => 'Password salah.']);
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('login'));
});
