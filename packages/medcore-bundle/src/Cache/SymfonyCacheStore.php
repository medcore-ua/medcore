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

namespace MedCore\Bundle\Cache;

use MedCore\Core\Contract\CacheStore;
use Psr\Cache\CacheItemPoolInterface;

final class SymfonyCacheStore implements CacheStore
{
    public function __construct(private readonly CacheItemPoolInterface $pool)
    {
    }

    public function get(string $key, mixed $default = null) : mixed
    {
        $item = $this->pool->getItem($key);

        return $item->isHit() ? $item->get() : $default;
    }

    public function has(string $key) : bool
    {
        return $this->pool->getItem($key)->isHit();
    }

    public function set(string $key, mixed $value, ?int $ttl = null) : bool
    {
        $item = $this->pool->getItem($key);
        $item->set($value);
        if (null !== $ttl) {
            $item->expiresAfter($ttl);
        }

        return $this->pool->save($item);
    }

    public function delete(string $key) : bool
    {
        return $this->pool->deleteItem($key);
    }

    public function deleteMultiple(array $keys) : bool
    {
        return [] === $keys || $this->pool->deleteItems($keys);
    }
}
