<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_development_database_seeder_refuses_to_run_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Development seed data may only be applied in local or testing environments.');

        $this->artisan('db:seed', ['--force' => true]);
    }

    public function test_development_database_seeder_refuses_to_run_in_staging(): void
    {
        $this->app['env'] = 'staging';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Development seed data may only be applied in local or testing environments.');

        $this->artisan('db:seed', ['--force' => true]);
    }

    public function test_development_database_seeder_creates_the_test_account_in_testing(): void
    {
        $this->artisan('db:seed');

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'client',
        ]);
    }
}
