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

class CacheService
{
    private const TAG_INDEX_PREFIX = '__tag_index_.';
    private const TRACKED_KEYS_KEY = '__medcore_cache_tracked_keys';

    private CacheStore $store;

    public function __construct(?CacheStore $store = null)
    {
        $this->store = $store ?? new InMemoryCacheStore();
    }

    /**
     * @template T
     * @param callable(): T $callback
     * @param string[] $tags
     * @return T
     */
    public function remember(
        string $key,
        callable $callback,
        int $ttl = 300,
        array $tags = []
    ) : mixed {
        $normalizedKey = self::normalizeKey($key);
        if ($this->store->has($normalizedKey)) {
            return $this->store->get($normalizedKey);
        }

        $value = $callback();
        $this->store->set($normalizedKey, $value, $ttl);
        $this->trackKey($normalizedKey);
        $this->registerTaggedKey($normalizedKey, $tags);

        return $value;
    }

    public function get(string $key, mixed $default = null) : mixed
    {
        return $this->store->get(self::normalizeKey($key), $default);
    }

    /**
     * @param string[] $tags
     */
    public function set(string $key, mixed $value, ?int $ttl = null, array $tags = []) : bool
    {
        $normalizedKey = self::normalizeKey($key);
        $success = $this->store->set($normalizedKey, $value, $ttl);
        if ($success) {
            $this->trackKey($normalizedKey);
            $this->registerTaggedKey($normalizedKey, $tags);
        }

        return $success;
    }

    public function delete(string $key) : bool
    {
        return $this->store->delete(self::normalizeKey($key));
    }

    /**
     * @param string[] $keys
     */
    public function deleteMultiple(array $keys) : bool
    {
        if ([] === $keys) {
            return true;
        }

        $normalized = array_map([self::class, 'normalizeKey'], $keys);

        return $this->store->deleteMultiple($normalized);
    }

    /**
     * @param string[] $tags
     */
    public function invalidateTags(array $tags) : bool
    {
        if ([] === $tags) {
            return true;
        }

        $success = true;

        foreach ($tags as $tag) {
            $indexKey = self::TAG_INDEX_PREFIX . self::normalizeKey($tag);
            $keys = $this->store->get($indexKey, []);
            if (is_array($keys) && [] !== $keys) {
                $success = $this->store->deleteMultiple($keys) && $success;
            }
            $success = $this->store->delete($indexKey) && $success;
        }

        return $success;
    }

    public function clear() : bool
    {
        $keys = $this->store->get(self::TRACKED_KEYS_KEY, []);
        $success = ! is_array($keys) || $this->store->deleteMultiple($keys);

        return $this->store->delete(self::TRACKED_KEYS_KEY) && $success;
    }

    public static function normalizeKey(string $key) : string
    {
        return (string)preg_replace('/[{}()\/\\\\@:]+/', '_', $key);
    }

    /**
     * @param string[] $tags
     */
    private function registerTaggedKey(string $normalizedKey, array $tags) : void
    {
        foreach ($tags as $tag) {
            $indexKey = self::TAG_INDEX_PREFIX . self::normalizeKey($tag);
            $keys = $this->store->get($indexKey, []);
            $keys = is_array($keys) ? $keys : [];

            if (! in_array($normalizedKey, $keys, true)) {
                $keys[] = $normalizedKey;
                $this->store->set($indexKey, $keys);
                $this->trackKey($indexKey);
            }
        }
    }

    private function trackKey(string $key) : void
    {
        $keys = $this->store->get(self::TRACKED_KEYS_KEY, []);
        $keys = is_array($keys) ? $keys : [];

        if (! in_array($key, $keys, true)) {
            $keys[] = $key;
            $this->store->set(self::TRACKED_KEYS_KEY, $keys);
        }
    }
}
