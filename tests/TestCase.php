<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\Support\TestSchema;

abstract class TestCase extends BaseTestCase
{
    /**
     * The buyer app owns no migrations (the seller app owns them all), so
     * the in-memory SQLite database is built from a test-only schema helper.
     */
    protected function setUp(): void
    {
        parent::setUp();

        TestSchema::create();
    }
}
