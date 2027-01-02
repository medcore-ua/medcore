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

use MedCore\Core\Contract\CacheStore;

final class InMemoryCacheStore implements CacheStore
{
    /** @var array<string, array{value: mixed, expires_at: float|null}> */
    private array $items = [];

    public function get(string $key, mixed $default = null) : mixed
    {
        if (! $this->has($key)) {
            return $default;
        }

        return $this->items[$key]['value'];
    }

    public function has(string $key) : bool
    {
        if (! isset($this->items[$key])) {
            return false;
        }

        $expiresAt = $this->items[$key]['expires_at'];
        if (null !== $expiresAt && $expiresAt <= microtime(true)) {
            unset($this->items[$key]);

            return false;
        }

        return true;
    }

    public function set(string $key, mixed $value, ?int $ttl = null) : bool
    {
        if (null !== $ttl && $ttl <= 0) {
            unset($this->items[$key]);

            return true;
        }

        $this->items[$key] = [
            'value' => $value,
            'expires_at' => null === $ttl ? null : microtime(true) + $ttl,
        ];

        return true;
    }

    public function delete(string $key) : bool
    {
        unset($this->items[$key]);

        return true;
    }

    public function deleteMultiple(array $keys) : bool
    {
        foreach ($keys as $key) {
            unset($this->items[$key]);
        }

        return true;
    }
}
