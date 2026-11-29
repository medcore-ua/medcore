<?php

namespace App\Tests\Infrastructure\RateLimiter;

use App\Infrastructure\RateLimiter\RateLimitStrategyFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\RateLimiter\Storage\CacheStorage;
use Symfony\Component\RateLimiter\Storage\InMemoryStorage;

class RateLimitStrategyFactoryTest extends TestCase
{
    public function testFixedWindowLimiterEnforcesLimitAndSupportsReset() : void
    {
        $factory = RateLimitStrategyFactory::createFixedWindow('test_login', 2, '15 minutes');
        $limiter = $factory->create('127.0.0.1');

        $first = $limiter->consume(1);
        $this->assertTrue($first->isAccepted());
        $this->assertSame(1, $first->getRemainingTokens());

        $second = $limiter->consume(1);
        $this->assertTrue($second->isAccepted());
        $this->assertSame(0, $second->getRemainingTokens());

        $third = $limiter->consume(1);
        $this->assertFalse($third->isAccepted());

        $limiter->reset();
        $afterReset = $limiter->consume(1);
        $this->assertTrue($afterReset->isAccepted());
        $this->assertSame(1, $afterReset->getRemainingTokens());
    }

    public function testSlidingWindowLimiterEnforcesLimitWithCacheStorage() : void
    {
        $storage = RateLimitStrategyFactory::createStorage(new ArrayAdapter());
        $this->assertInstanceOf(CacheStorage::class, $storage);

        $factory = RateLimitStrategyFactory::createSlidingWindow('test_api', 3, '1 minute', $storage);
        $limiter = $factory->create('user_10');

        $this->assertTrue($limiter->consume(1)->isAccepted());
        $this->assertTrue($limiter->consume(1)->isAccepted());
        $this->assertTrue($limiter->consume(1)->isAccepted());

        $rejected = $limiter->consume(1);
        $this->assertFalse($rejected->isAccepted());
        $this->assertSame(3, $rejected->getLimit());
    }

    public function testCreateStorageDefaultsToInMemoryStorage() : void
    {
        $storage = RateLimitStrategyFactory::createStorage();

        $this->assertInstanceOf(InMemoryStorage::class, $storage);
    }
}
