<?php

test('public registration is disabled so staff accounts are strictly managed by Manager', function () {
    $this->get('/register')->assertNotFound();

    $this->post('/register', [
        'name' => 'Rogue Manager',
        'email' => 'rogue@skinpos.id',
        'role' => 'Manager',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();

    $this->assertGuest();
});
