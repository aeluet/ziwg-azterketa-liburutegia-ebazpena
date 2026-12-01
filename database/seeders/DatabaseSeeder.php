<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Egilea;
use App\Models\Generoa;
use App\Models\Liburua;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@liburutegia.eus',
            'role' => Role::Admin,
            'password' => Hash::make('Admin-12345'), // Replace with a secure password
        ]);

        User::factory()->create([
            'name' => 'Irakurlea',
            'email' => 'irakurlea@liburutegia.eus',
            'password' => Hash::make('Admin-12345'),
        ]);

        $this->call([GeneroaSeeder::class, EgileaSeeder::class]);

        Liburua::factory(20)
            ->recycle(Generoa::all())
            ->recycle(Egilea::all())
            ->create();
    }
}
