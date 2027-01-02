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

namespace MedCore\Core\Infrastructure\Lock;

use Symfony\Component\Lock\PersistingStoreInterface;
use Symfony\Component\Lock\Store\FlockStore;
use Symfony\Component\Lock\Store\InMemoryStore;
use Symfony\Component\Lock\Store\RedisStore;
use Symfony\Component\Lock\Store\StoreFactory;

class LockStoreFactory
{
    public static function createFromDsn(#[\SensitiveParameter] string $dsn) : PersistingStoreInterface
    {
        if ('in-memory' === $dsn) {
            return new InMemoryStore();
        }

        if ('flock' === $dsn) {
            return new FlockStore();
        }

        if (str_starts_with($dsn, 'flock://')) {
            $path = substr($dsn, 8);

            return new FlockStore('' !== $path ? $path : null);
        }

        return StoreFactory::createStore($dsn);
    }

    public static function createFileStore(?string $lockPath = null) : FlockStore
    {
        return new FlockStore($lockPath);
    }

    public static function createRedisStore(object $redisConnection) : RedisStore
    {
        return new RedisStore($redisConnection);
    }
}
