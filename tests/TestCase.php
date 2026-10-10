<?php

namespace Tests;

use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Seed roles and permissions before each test that refreshes the database.
     */
    protected bool $seed = true;

    protected string $seeder = RoleAndPermissionSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();

        // Tests must not depend on a compiled frontend build.
        $this->withoutVite();
    }
}
