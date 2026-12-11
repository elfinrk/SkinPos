<?php

it('redirects root to login when guest', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
