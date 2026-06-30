<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@catalogo.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'user@catalogo.com',
            'role' => 'user',
        ]);

        $this->call([
            MovieSeeder::class,
        ]);
    }
}
