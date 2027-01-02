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

use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\SharedLockInterface;

class LockManager
{
    private LockFactory $lockFactory;

    public function __construct(LockFactory $lockFactory)
    {
        $this->lockFactory = $lockFactory;
    }

    public function acquire(
        string $resource,
        float $ttl = 30.0,
        int $maxRetries = 3,
        int $retryDelayMs = 100
    ) : SharedLockInterface {
        $lock = $this->lockFactory->createLock($resource, $ttl, true);
        $attempts = 1 + max(0, $maxRetries);

        for ($attempt = 1; $attempt <= $attempts; ++$attempt) {
            if ($lock->acquire(false)) {
                return $lock;
            }

            if ($attempt < $attempts && $retryDelayMs > 0) {
                usleep($retryDelayMs * 1000);
            }
        }

        throw new LockAcquisitionException(sprintf(
            'Could not acquire lock for resource "%s" after %d attempts.',
            $resource,
            $attempts
        ));
    }

    /**
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function run(
        string $resource,
        callable $callback,
        float $ttl = 30.0,
        int $maxRetries = 3,
        int $retryDelayMs = 100
    ) : mixed {
        $lock = $this->acquire($resource, $ttl, $maxRetries, $retryDelayMs);

        try {
            return $callback();
        } finally {
            $lock->release();
        }
    }
}
