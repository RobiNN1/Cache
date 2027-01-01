# Simple cache

Simple cache for PHP with support for Redis, Memcached, APCu, and Files.

![Visitor Badge](https://visitor-badge.laobi.icu/badge?page_id=RobiNN1.Cache)

## Installation

```bash
composer require robinn/cache
```

## Usage

```php
$cache = new RobiNN\Cache\Cache([
    // Available config options
    'storage'   => 'file', // apcu|file|memcached|redis
    'file'      => [
        'path' => __DIR__.'/cache', // The path to the folder containing the cached content.
        //'secret' => 'secret_key', // For securing file names (optional).
        //'remove_expired' => true, // Automatically remove all expired keys (it can affect performance) (optional).
    ],
    'redis'     => [
        'host' => '127.0.0.1', // Optional when a path is specified.
        'port' => 6379, // Optional when the default port is used.
        //'database' => 0, // Default database (optional).
        //'username' => '', // ACL - requires Redis >= 6.0 (optional).
        //'password' => '', // Optional.
        //'path' => '/var/run/redis/redis-server.sock', // Unix domain socket (optional).
    ],
    'memcached' => [
        'host' => '127.0.0.1', // Optional when a path is specified.
        'port' => 11211, // Optional when the default port is used.
        //'path' => '/var/run/memcached/memcached.sock', // Unix domain socket (optional).
        //'sasl_username' => '', // SASL auth (optional).
        //'sasl_password' => '', // SASL auth (optional).
    ],
]);

$key = 'item-key';

if ($cache->exists($key)) {
    $data = $cache->get($key);
} else {
    $data = 'item-value';
    $cache->set($key, $data, 3600); // Expires in 1 hour, without the third parameter it never expires
}

// The above code can also be shortened to one line
$data = $cache->remember($key, 'item-value', 3600);

// Or with a closure that is executed only on a cache miss
$data = $cache->remember($key, static fn () => 'item-value', 3600);

print_r($data); // item-value
```

The constructor throws `RobiNN\Cache\CacheException` if the extension is missing, the server is not available,
or the directory cannot be created.

> Only scalars, arrays and null can be cached. Objects are not restored, they are returned as `__PHP_Incomplete_Class`.

## Methods

| Method                                                 | Return | Description                                                    |
|--------------------------------------------------------|--------|----------------------------------------------------------------|
| `isConnected()`                                        | bool   | Check connection.                                              |
| `exists(string $key)`                                  | bool   | Check if the data is cached.                                   |
| `set(string $key, mixed $data, int $seconds = 0)`      | bool   | Save data to cache. It never expires if `$seconds` is 0.       |
| `get(string $key)`                                     | mixed  | Get data by key, or false if it is not cached.                 |
| `remember(string $key, mixed $data, int $seconds = 0)` | mixed  | Get the data, or store and return `$data` if it is not cached. |
| `delete(string $key)`                                  | bool   | Delete data by key.                                            |
| `flush()`                                              | bool   | Delete all data from cache.                                    |

> `flush()` deletes everything in the storage, not only data saved by this library:
> the configured `database` in Redis, the whole Memcached server, the whole APCu cache, or all `*.cache` files in `path`.

## Custom storage

Create a class that implements `RobiNN\Cache\CacheInterface` and pass it in the second parameter.
Its constructor gets an array with the config under the same name.

```php
$cache = new RobiNN\Cache\Cache([
    'storage' => 'custom',
    'custom'  => ['option' => 'value'],
], [
    'custom' => CustomStorage::class,
]);
```

## Requirements

- PHP >= 8.5
- Extension for the storage you want to use: `redis`, `memcached` (or `memcache`), `apcu`. Files do not need any.
