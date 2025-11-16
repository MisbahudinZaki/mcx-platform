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
            'name' => 'Misbahudin Zaki',
            'username' => 'misbahudin.zaki',
            'email' => 'misbahudinzaki07@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'obn'
        ]);

        User::factory()->create([
            'name' => 'Han',
            'username' => 'han.bu',
            'email' => 'han@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'bu'
        ]);
    }
}
