<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Safety net: the tests rebuild their database from scratch, so they must never run against the real one.
     * (This happens when `php artisan config:cache` is active, because phpunit.xml's settings are then ignored.)
     */
    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
            $this->fail('Refusing to run: the tests are not using the in-memory test database. Run `php artisan config:clear` first.');
        }
    }
}
