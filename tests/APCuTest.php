<?php
/**
 * This file is part of the RobiNN\Cache.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\Cache\Tests;

use RobiNN\Cache\Cache;
use RobiNN\Cache\CacheException;

final class APCuTest extends CacheTestCase {
    /**
     * @throws CacheException
     */
    protected function setUp(): void {
        if (!function_exists('apcu_enabled') || !apcu_enabled()) {
            $this->markTestSkipped('APCu is not enabled, run the tests with "composer test" or set apc.enable_cli=1.');
        }

        $this->cache = new Cache([
            'storage' => 'apcu',
        ]);
    }
}
