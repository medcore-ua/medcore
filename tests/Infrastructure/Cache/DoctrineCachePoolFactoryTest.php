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

    use MedCore\Bridge\Laravel\Cache\DoctrineCachePoolFactory;
    use InvalidArgumentException;
    use PHPUnit\Framework\TestCase;
    use Predis\Client;
    use Symfony\Component\Cache\Adapter\ArrayAdapter;
    use Symfony\Component\Cache\Adapter\FilesystemAdapter;
    use Symfony\Component\Cache\Adapter\RedisAdapter;
    use Symfony\Component\Cache\Adapter\TagAwareAdapterInterface;

    class DoctrineCachePoolFactoryTest extends TestCase
    {
        public function testCreatesTagAwareMemoryAdapterFromDsn() : void
        {
            $adapter = DoctrineCachePoolFactory::createFromDsn('memory', 'test_ns', 60, true);

            $this->assertInstanceOf(TagAwareAdapterInterface::class, $adapter);
        }

        public function testCreatesPlainMemoryAdapterWhenTagAwareIsDisabled() : void
        {
            $adapter = DoctrineCachePoolFactory::createFromDsn('array', 'test_ns', 60, false);

            $this->assertInstanceOf(ArrayAdapter::class, $adapter);
        }

        public function testCreatesTagAwareFilesystemAdapterFromDsn() : void
        {
            $adapter = DoctrineCachePoolFactory::createFromDsn('filesystem', 'test_ns', 60, true);

            $this->assertInstanceOf(TagAwareAdapterInterface::class, $adapter);
        }

        public function testCreatesPlainFileAdapterWithCustomDirectoryFromDsn() : void
        {
            $adapter = DoctrineCachePoolFactory::createFromDsn(
                'file://' . sys_get_temp_dir(),
                'test_ns',
                60,
                false
            );

            $this->assertInstanceOf(FilesystemAdapter::class, $adapter);
        }

        public function testCreatesRedisAdapterExplicitlyAndFromDsn() : void
        {
            $plainRedis = DoctrineCachePoolFactory::createRedisAdapter(new Client(), 'test_ns', 60, false);
            $this->assertInstanceOf(RedisAdapter::class, $plainRedis);

            $tagAwareRedis = DoctrineCachePoolFactory::createFromDsn(
                'redis://localhost:6379?class=' . rawurlencode(Client::class),
                'test_ns',
                60,
                true
            );
            $this->assertInstanceOf(TagAwareAdapterInterface::class, $tagAwareRedis);
        }

        public function testThrowsOnUnsupportedBackendDsn() : void
        {
            $this->expectException(InvalidArgumentException::class);
            $this->expectExceptionMessage('Unsupported cache backend DSN "unsupported://backend".');

            DoctrineCachePoolFactory::createFromDsn('unsupported://backend');
        }
    }
}
