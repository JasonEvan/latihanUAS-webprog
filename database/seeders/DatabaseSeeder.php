<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Jason Evan',
            'email' => '7ason3van@gmail.com',
            'role' => 'user'
        ]);

        User::factory()->create([
            'name' => 'Angga',
            'email' => 'angga@gmail.com',
            'role' => 'admin'
        ]);

        $this->call([
            ProductSeeder::class,
            TransactionSeeder::class,
            TransactionProductSeeder::class
        ]);
    }
}
