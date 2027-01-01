<?php
/**
 * This file is part of the RobiNN\Cache.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\Cache\Tests;

use RobiNN\Cache\Cache;
use RobiNN\Cache\CacheException;

final class MemcachedTest extends CacheTestCase {
    /**
     * @throws CacheException
     */
    protected function setUp(): void {
        $this->cache = new Cache([
            'storage'   => 'memcached',
            'memcached' => ['host' => '127.0.0.1'],
        ]);
    }

    public function testLongExpiration(): void {
        $key = 'pu-test-long-expiration';

        $this->assertTrue($this->cache->set($key, 'value', 60 * 60 * 24 * 31));
        $this->assertSame('value', $this->cache->get($key));

        $this->cache->delete($key);
    }
}
