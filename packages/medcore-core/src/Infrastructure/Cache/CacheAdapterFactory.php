<?php

/*
 *
 *                      _
 *   _ __ ___   ___  __| | ___ ___  _ __ ___       _   _  __ _
 *  | '_ ` _ \ / _ \/ _` |/ __/ _ \| '__/ _ \_____| | | |/ _` |
 *  | | | | | |  __/ (_| | (_| (_) | | |  __/_____| |_| | (_| |
 *  |_| |_| |_|\___|\__,_|\___\___/|_|  \___|      \__,_|\__,_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author MedCore Ukraine
 * @link https://medcore.pp.ua/
 *
 *
 */

namespace MedCore\Core\Infrastructure\Cache;

use InvalidArgumentException;
use Psr\Cache\CacheItemPoolInterface;
use Psr\SimpleCache\CacheInterface as SimpleCacheInterface;
use Symfony\Component\Cache\Adapter\AdapterInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Component\Cache\Adapter\RedisAdapter;
use Symfony\Component\Cache\Adapter\TagAwareAdapter;
use Symfony\Component\Cache\Psr16Cache;

class CacheAdapterFactory
{
    public static function createFromDsn(
        #[\SensitiveParameter] string $dsn,
        string $namespace = '',
        int $defaultLifetime = 0,
        bool $tagAware = true
    ) : AdapterInterface {
        if ('memory' === $dsn || 'array' === $dsn) {
            return self::createMemoryAdapter($defaultLifetime, $tagAware);
        }

        if ('filesystem' === $dsn || 'file' === $dsn) {
            return self::createFileAdapter($namespace, $defaultLifetime, null, $tagAware);
        }

        if (str_starts_with($dsn, 'file://')) {
            $directory = substr($dsn, 7);

            return self::createFileAdapter(
                $namespace,
                $defaultLifetime,
                '' !== $directory ? $directory : null,
                $tagAware
            );
        }

        if (str_starts_with($dsn, 'redis://') || str_starts_with($dsn, 'rediss://')) {
            $connection = RedisAdapter::createConnection($dsn);

            return self::createRedisAdapter($connection, $namespace, $defaultLifetime, $tagAware);
        }

        throw new InvalidArgumentException(sprintf('Unsupported cache backend DSN "%s".', $dsn));
    }

    public static function createMemoryAdapter(
        int $defaultLifetime = 0,
        bool $tagAware = true
    ) : AdapterInterface {
        $adapter = new ArrayAdapter($defaultLifetime);

        return $tagAware ? new TagAwareAdapter($adapter) : $adapter;
    }

    public static function createFileAdapter(
        string $namespace = '',
        int $defaultLifetime = 0,
        ?string $directory = null,
        bool $tagAware = true
    ) : AdapterInterface {
        $adapter = new FilesystemAdapter($namespace, $defaultLifetime, $directory);

        return $tagAware ? new TagAwareAdapter($adapter) : $adapter;
    }

    public static function createRedisAdapter(
        object $redisConnection,
        string $namespace = '',
        int $defaultLifetime = 0,
        bool $tagAware = true
    ) : AdapterInterface {
        $adapter = new RedisAdapter($redisConnection, $namespace, $defaultLifetime);

        return $tagAware ? new TagAwareAdapter($adapter) : $adapter;
    }

    public static function createPsr16Cache(CacheItemPoolInterface $pool) : SimpleCacheInterface
    {
        return new Psr16Cache($pool);
    }
}
