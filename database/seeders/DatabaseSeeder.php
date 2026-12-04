<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! in_array(app()->environment(), ['local', 'testing'], true)) {
            throw new RuntimeException('Development seed data may only be applied in local or testing environments.');
        }

        // User::factory(10)->create();

        User::factory()->create([
            'nom' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
