<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** The products and made-up accounts for development, all with the password "password". */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
        User::factory(10)->create();
        $this->call(ProductsTableSeeder::class);
    }
}
