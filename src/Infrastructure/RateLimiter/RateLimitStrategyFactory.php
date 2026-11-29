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

namespace App\Infrastructure\RateLimiter;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\RateLimiter\Storage\CacheStorage;
use Symfony\Component\RateLimiter\Storage\InMemoryStorage;
use Symfony\Component\RateLimiter\Storage\StorageInterface;

class RateLimitStrategyFactory
{
    public static function createFixedWindow(
        string $id,
        int $limit,
        string $interval = '1 minute',
        ?StorageInterface $storage = null,
        ?LockFactory $lockFactory = null
    ) : RateLimiterFactory {
        return new RateLimiterFactory(
            [
                'id' => $id,
                'policy' => 'fixed_window',
                'limit' => $limit,
                'interval' => $interval,
            ],
            $storage ?? new InMemoryStorage(),
            $lockFactory
        );
    }

    public static function createSlidingWindow(
        string $id,
        int $limit,
        string $interval = '1 minute',
        ?StorageInterface $storage = null,
        ?LockFactory $lockFactory = null
    ) : RateLimiterFactory {
        return new RateLimiterFactory(
            [
                'id' => $id,
                'policy' => 'sliding_window',
                'limit' => $limit,
                'interval' => $interval,
            ],
            $storage ?? new InMemoryStorage(),
            $lockFactory
        );
    }

    public static function createStorage(?CacheItemPoolInterface $cachePool = null) : StorageInterface
    {
        if (null !== $cachePool) {
            return new CacheStorage($cachePool);
        }

        return new InMemoryStorage();
    }
}
