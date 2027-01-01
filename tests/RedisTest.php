<?php
/**
 * This file is part of the RobiNN\Cache.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\Cache\Tests;

use RobiNN\Cache\Cache;
use RobiNN\Cache\CacheException;

final class RedisTest extends CacheTestCase {
    /**
     * @throws CacheException
     */
    protected function setUp(): void {
        $this->cache = new Cache([
            'storage' => 'redis',
            'redis'   => ['host' => '127.0.0.1'],
        ]);
    }

    /**
     * @throws CacheException
     */
    public function testFlushOnlySelectedDatabase(): void {
        $other = new Cache([
            'storage' => 'redis',
            'redis'   => ['host' => '127.0.0.1', 'database' => '1'],
        ]);
        $key = 'pu-test-flush-database';

        $this->cache->set($key, 'default');
        $other->set($key, 'other');

        $this->assertTrue($this->cache->flush());
        $this->assertFalse($this->cache->exists($key));
        $this->assertSame('other', $other->get($key));

        $other->delete($key);
    }
}
