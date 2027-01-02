<?php

namespace Predis {
    if (! interface_exists(ClientInterface::class)) {
        interface ClientInterface
        {
            public function getOptions() : object;
        }
    }

    if (! class_exists(Client::class)) {
        class Client implements ClientInterface
        {
            /** @var array<string, mixed> */
            public array $parameters;
            /** @var array<string, mixed> */
            public array $options;

            /**
             * @param array<string, mixed> $parameters
             * @param array<string, mixed> $options
             */
            public function __construct(array $parameters = [], array $options = [])
            {
                $this->parameters = $parameters;
                $this->options = $options;
            }

            public function getOptions() : object
            {
                return (object)['exceptions' => false];
            }
        }
    }
}

namespace App\Tests\Infrastructure\Lock {

    use MedCore\Core\Infrastructure\Lock\LockStoreFactory;
    use PHPUnit\Framework\TestCase;
    use Predis\Client;
    use Symfony\Component\Lock\Store\FlockStore;
    use Symfony\Component\Lock\Store\InMemoryStore;
    use Symfony\Component\Lock\Store\RedisStore;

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

        public function testCreatesRedisStoreExplicitlyAndFromDsn() : void
        {
            $store = LockStoreFactory::createRedisStore(new Client());
            $this->assertInstanceOf(RedisStore::class, $store);

            $dsnStore = LockStoreFactory::createFromDsn('redis://localhost:6379?class=' . rawurlencode(Client::class));
            $this->assertInstanceOf(RedisStore::class, $dsnStore);
        }
    }
}
