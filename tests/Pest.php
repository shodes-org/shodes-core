<?php

use Tests\TestCase;

/*
 * Feature tests boot the application through `Tests\TestCase`.
 * Unit tests stay plain tests without the framework.
 */
pest()->extend(TestCase::class)->in('Feature');
