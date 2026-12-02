<?php

test('public registration page is unavailable', function () {
    $this->get('/register')->assertNotFound();
});

test('a forged registration request cannot create an account', function () {
    $this->post('/register', [
        'name' => 'Unexpected Account',
        'email' => 'forged@example.test',
        'password' => 'test-only-password',
        'password_confirmation' => 'test-only-password',
        'is_admin' => true,
    ])->assertNotFound();

    $this->assertDatabaseMissing('users', ['email' => 'forged@example.test']);
    $this->assertGuest();
});
