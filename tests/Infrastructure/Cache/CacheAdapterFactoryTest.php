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

namespace App\Tests\Infrastructure\Cache {

    use MedCore\Core\Infrastructure\Cache\CacheAdapterFactory;
    use InvalidArgumentException;
    use PHPUnit\Framework\TestCase;
    use Predis\Client;
    use Psr\SimpleCache\CacheInterface as SimpleCacheInterface;
    use Symfony\Component\Cache\Adapter\ArrayAdapter;
    use Symfony\Component\Cache\Adapter\FilesystemAdapter;
    use Symfony\Component\Cache\Adapter\RedisAdapter;
    use Symfony\Component\Cache\Adapter\TagAwareAdapterInterface;

    class CacheAdapterFactoryTest extends TestCase
    {
        public function testCreatesTagAwareMemoryAdapterFromDsn() : void
        {
            $adapter = CacheAdapterFactory::createFromDsn('memory', 'test_ns', 60, true);

            $this->assertInstanceOf(TagAwareAdapterInterface::class, $adapter);
        }

        public function testCreatesPlainMemoryAdapterWhenTagAwareIsDisabled() : void
        {
            $adapter = CacheAdapterFactory::createFromDsn('array', 'test_ns', 60, false);

            $this->assertInstanceOf(ArrayAdapter::class, $adapter);
        }

        public function testCreatesTagAwareFilesystemAdapterFromDsn() : void
        {
            $adapter = CacheAdapterFactory::createFromDsn('filesystem', 'test_ns', 60, true);

            $this->assertInstanceOf(TagAwareAdapterInterface::class, $adapter);
        }

        public function testCreatesPlainFileAdapterWithCustomDirectoryFromDsn() : void
        {
            $adapter = CacheAdapterFactory::createFromDsn(
                'file://' . sys_get_temp_dir(),
                'test_ns',
                60,
                false
            );

            $this->assertInstanceOf(FilesystemAdapter::class, $adapter);
        }

        public function testCreatesRedisAdapterExplicitlyAndFromDsn() : void
        {
            $plainRedis = CacheAdapterFactory::createRedisAdapter(new Client(), 'test_ns', 60, false);
            $this->assertInstanceOf(RedisAdapter::class, $plainRedis);

            $tagAwareRedis = CacheAdapterFactory::createFromDsn(
                'redis://localhost:6379?class=' . rawurlencode(Client::class),
                'test_ns',
                60,
                true
            );
            $this->assertInstanceOf(TagAwareAdapterInterface::class, $tagAwareRedis);
        }

        public function testCreatesPsr16SimpleCacheWrapper() : void
        {
            $pool = CacheAdapterFactory::createMemoryAdapter();
            $psr16 = CacheAdapterFactory::createPsr16Cache($pool);

            $this->assertInstanceOf(SimpleCacheInterface::class, $psr16);
            $this->assertTrue($psr16->set('greeting', 'hello', 60));
            $this->assertSame('hello', $psr16->get('greeting'));
        }

        public function testThrowsOnUnsupportedBackendDsn() : void
        {
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('Unsupported cache backend DSN "unsupported://backend".');

            CacheAdapterFactory::createFromDsn('unsupported://backend');
        }
    }
}
