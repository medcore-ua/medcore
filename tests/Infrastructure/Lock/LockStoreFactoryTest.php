<?php

namespace App\Tests\Infrastructure\Lock;

use App\Infrastructure\Lock\LockStoreFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Lock\Store\FlockStore;
use Symfony\Component\Lock\Store\InMemoryStore;

class LockStoreFactoryTest extends TestCase
{
    public function testCreatesInMemoryStoreFromDsn() : void
    {
        $store = LockStoreFactory::createFromDsn('in-memory');

        $this->assertInstanceOf(InMemoryStore::class, $store);
    }

    public function testCreatesFlockStoreFromDsn() : void
    {
        $store = LockStoreFactory::createFromDsn('flock');

        $this->assertInstanceOf(FlockStore::class, $store);
    }

    public function testCreatesFlockStoreWithCustomPathFromDsn() : void
    {
        $store = LockStoreFactory::createFromDsn('flock://' . sys_get_temp_dir());

        $this->assertInstanceOf(FlockStore::class, $store);
    }

    public function testCreatesFileStoreExplicitly() : void
    {
        $store = LockStoreFactory::createFileStore(sys_get_temp_dir());

        $this->assertInstanceOf(FlockStore::class, $store);
    }
}
