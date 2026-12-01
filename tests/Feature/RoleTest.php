<?php

use App\Enums\Role;
use App\Models\User;

test('new registered users get the user role', function () {
    $this->post('/register', [
        'name' => 'Ane',
        'email' => 'ane@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    expect(User::where('email', 'ane@example.com')->sole()->role)->toBe(Role::User);
});

test('the role is stored as text and read back as the enum', function () {
    $user = User::factory()->admin()->create();

    $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'admin']);

    expect($user->fresh()->role)->toBe(Role::Admin);
});
