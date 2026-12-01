<?php

use App\Enums\Role;
use App\Models\Egilea;
use App\Models\Generoa;
use App\Models\Liburua;
use App\Models\User;

test('the seeder creates an admin, genres, authors and books', function () {
    $this->seed();

    expect(User::where('role', Role::Admin)->count())->toBeGreaterThanOrEqual(1)
        ->and(Generoa::count())->toBeGreaterThan(0)
        ->and(Egilea::count())->toBeGreaterThan(0)
        ->and(Liburua::count())->toBeGreaterThan(0);
});
