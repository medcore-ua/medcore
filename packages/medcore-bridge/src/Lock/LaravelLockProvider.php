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

namespace MedCore\Bridge\Laravel\Lock;

use Illuminate\Contracts\Cache\LockProvider as LaravelLockProviderContract;
use MedCore\Core\Contract\Lock;
use MedCore\Core\Contract\LockProvider;

final class LaravelLockProvider implements LockProvider
{
    public function __construct(private readonly LaravelLockProviderContract $lockProvider)
    {
    }

    public function create(string $resource, float $ttl) : Lock
    {
        $lock = $this->lockProvider->lock($resource, max(1, (int) ceil($ttl)));

        return new class ($lock) implements Lock {
            public function __construct(private readonly \Illuminate\Contracts\Cache\Lock $lock)
            {
            }

            public function acquire() : bool
            {
                return $this->lock->get();
            }

            public function release() : void
            {
                $this->lock->release();
            }
        };
    }
}
