<?php

use App\Models\User;

test('self-service profile routes are disabled to prevent demo/staff account tampering', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/profile')->assertNotFound();
    $this->actingAs($user)->patch('/profile', [
        'name' => 'Test User',
        'email' => 'test@example.com',
    ])->assertNotFound();
    $this->actingAs($user)->delete('/profile', [
        'password' => 'password',
    ])->assertNotFound();
});
