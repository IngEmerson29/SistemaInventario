<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\User;
use Database\Seeders\CategoriaSeeder;
use Database\Seeders\ProductosSeeder;
use Database\Seeders\UserSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Emerson',
            'email' => 'chancayemerson@gmail.com',
            'password' => bcrypt('GRANDprime29'),
            'admin' => true // Ensure to hash the password
        ]);

        $this->call([
            CategoriaSeeder::class,
            ProductosSeeder::class,
            UserSeeder::class,
        ]);
    }
}
