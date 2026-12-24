<?php

namespace Tests;

use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests must run without built browser files.
        $this->withoutVite();

        // A throwaway key for each test, so that no `.env` file is needed and no key is stored in Git.
        config(['app.key' => 'base64:'.base64_encode(Encrypter::generateKey(config()->string('app.cipher')))]);
    }
}
