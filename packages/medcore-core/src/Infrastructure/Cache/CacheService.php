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

use Psr\Cache\CacheItemPoolInterface;
use Psr\SimpleCache\CacheInterface as SimpleCacheInterface;
use Symfony\Component\Cache\Adapter\AdapterInterface;
use Symfony\Component\Cache\Adapter\TagAwareAdapter;
use Symfony\Component\Cache\Adapter\TagAwareAdapterInterface;
use Symfony\Component\Cache\CacheItem;

class CacheService
{
    private const TAG_INDEX_PREFIX = '__tag_index_.';

    private CacheItemPoolInterface $pool;
    private SimpleCacheInterface $simpleCache;

    public function __construct(?CacheItemPoolInterface $pool = null)
    {
        if (null === $pool) {
            $pool = CacheAdapterFactory::createMemoryAdapter();
        } elseif ($pool instanceof AdapterInterface && ! $pool instanceof TagAwareAdapterInterface) {
            $pool = new TagAwareAdapter($pool);
        }

        $this->pool = $pool;
        $this->simpleCache = CacheAdapterFactory::createPsr16Cache($this->pool);
    }

    public function getPool() : CacheItemPoolInterface
    {
        return $this->pool;
    }

    public function getSimpleCache() : SimpleCacheInterface
    {
        return $this->simpleCache;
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
        $item = $this->pool->getItem($normalizedKey);

        if ($item->isHit()) {
            return $item->get();
        }

        $value = $callback();
        $item->set($value);
        $item->expiresAfter($ttl);

        if ([] !== $tags) {
            if ($item instanceof CacheItem && $this->pool instanceof TagAwareAdapterInterface) {
                $item->tag($tags);
            }
            $this->registerTaggedKey($normalizedKey, $tags);
        }

        $this->pool->save($item);

        return $value;
    }

    public function get(string $key, mixed $default = null) : mixed
    {
        return $this->simpleCache->get(self::normalizeKey($key), $default);
    }

    /**
     * @param string[] $tags
     */
    public function set(string $key, mixed $value, ?int $ttl = null, array $tags = []) : bool
    {
        $normalizedKey = self::normalizeKey($key);
        $item = $this->pool->getItem($normalizedKey);
        $item->set($value);

        if (null !== $ttl) {
            $item->expiresAfter($ttl);
        }

        if ([] !== $tags) {
            if ($item instanceof CacheItem && $this->pool instanceof TagAwareAdapterInterface) {
                $item->tag($tags);
            }
            $this->registerTaggedKey($normalizedKey, $tags);
        }

        return $this->pool->save($item);
    }

    public function delete(string $key) : bool
    {
        return $this->pool->deleteItem(self::normalizeKey($key));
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

        return $this->pool->deleteItems($normalized);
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

        if ($this->pool instanceof TagAwareAdapterInterface) {
            $success = $this->pool->invalidateTags($tags);
        }

        foreach ($tags as $tag) {
            $indexKey = self::TAG_INDEX_PREFIX . self::normalizeKey($tag);
            $indexItem = $this->pool->getItem($indexKey);
            if ($indexItem->isHit()) {
                $keys = $indexItem->get();
                if (is_array($keys) && [] !== $keys) {
                    $this->pool->deleteItems($keys);
                }
                $this->pool->deleteItem($indexKey);
            }
        }

        return $success;
    }

    public function clear() : bool
    {
        return $this->pool->clear();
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
            $indexItem = $this->pool->getItem($indexKey);
            $keys = $indexItem->isHit() && is_array($indexItem->get()) ? $indexItem->get() : [];

            if (! in_array($normalizedKey, $keys, true)) {
                $keys[] = $normalizedKey;
                $indexItem->set($keys);
                $this->pool->save($indexItem);
            }
        }
    }
}
