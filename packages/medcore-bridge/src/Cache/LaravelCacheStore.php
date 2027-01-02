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

namespace MedCore\Bridge\Laravel\Cache;

use Illuminate\Contracts\Cache\Repository;
use MedCore\Core\Contract\CacheStore;

final class LaravelCacheStore implements CacheStore
{
    public function __construct(private readonly Repository $repository)
    {
    }

    public function get(string $key, mixed $default = null) : mixed
    {
        return $this->repository->get($key, $default);
    }

    public function has(string $key) : bool
    {
        $missing = new \stdClass();

        return $this->repository->get($key, $missing) !== $missing;
    }

    public function set(string $key, mixed $value, ?int $ttl = null) : bool
    {
        if (null === $ttl) {
            $this->repository->forever($key, $value);

            return true;
        }

        if ($ttl <= 0) {
            $this->repository->forget($key);

            return true;
        }

        return $this->repository->put($key, $value, $ttl);
    }

    public function delete(string $key) : bool
    {
        return $this->repository->forget($key);
    }

    public function deleteMultiple(array $keys) : bool
    {
        $success = true;
        foreach ($keys as $key) {
            $success = $this->repository->forget($key) && $success;
        }

        return $success;
    }
}
