<?php

namespace App\Tests\Infrastructure\Cache;

use MedCore\Core\Infrastructure\Cache\CacheService;
use PHPUnit\Framework\TestCase;
use Psr\Cache\CacheItemPoolInterface;
use Psr\SimpleCache\CacheInterface as SimpleCacheInterface;
use Symfony\Component\Cache\Adapter\ArrayAdapter;

class CacheServiceTest extends TestCase
{
    public function testExposesPsr6PoolAndPsr16SimpleCache() : void
    {
        $service = new CacheService(new ArrayAdapter());

        $this->assertInstanceOf(CacheItemPoolInterface::class, $service->getPool());
        $this->assertInstanceOf(SimpleCacheInterface::class, $service->getSimpleCache());
    }

    public function testRememberCachesCallbackResultUntilDeleted() : void
    {
        $service = new CacheService(new ArrayAdapter());
        $invocations = 0;

        $first = $service->remember('query.active_doctors', static function () use (&$invocations) : int {
            ++$invocations;

            return 14;
        }, 300, ['doctors']);

        $second = $service->remember('query.active_doctors', static function () use (&$invocations) : int {
            ++$invocations;

            return 99;
        }, 300, ['doctors']);

        $this->assertSame(14, $first);
        $this->assertSame(14, $second);
        $this->assertSame(1, $invocations);

        $service->delete('query.active_doctors');

        $third = $service->remember('query.active_doctors', static function () use (&$invocations) : int {
            ++$invocations;

            return 21;
        }, 300, ['doctors']);

        $this->assertSame(21, $third);
        $this->assertSame(2, $invocations);
    }

    public function testSetGetAndDeleteMultipleWithReservedKeyCharacters() : void
    {
        $service = new CacheService();

        $this->assertTrue($service->set('patient:{42}/summary', ['name' => 'Іван'], 120));
        $this->assertTrue($service->set('patient:{43}/summary', ['name' => 'Олена'], 120));

        $this->assertSame(['name' => 'Іван'], $service->get('patient:{42}/summary'));
        $this->assertSame('missing', $service->get('patient:{99}/summary', 'missing'));

        $this->assertTrue($service->deleteMultiple(['patient:{42}/summary', 'patient:{43}/summary']));
        $this->assertNull($service->get('patient:{42}/summary'));
        $this->assertNull($service->get('patient:{43}/summary'));
    }

    public function testInvalidateTagsRemovesOnlyMatchingTaggedItems() : void
    {
        $service = new CacheService();

        $service->set('kpi.revenue', 15000.0, 300, ['kpi_calculations', 'kpi_type_revenue_generated']);
        $service->set('kpi.appointments', 42.0, 300, ['kpi_calculations', 'kpi_type_appointments_count']);
        $service->set('user.profile.1', ['id' => 1], 300, ['user']);

        $this->assertTrue($service->invalidateTags(['kpi_type_revenue_generated']));

        $this->assertNull($service->get('kpi.revenue'));
        $this->assertSame(42.0, $service->get('kpi.appointments'));
        $this->assertSame(['id' => 1], $service->get('user.profile.1'));

        $this->assertTrue($service->invalidateTags(['kpi_calculations']));
        $this->assertNull($service->get('kpi.appointments'));
        $this->assertSame(['id' => 1], $service->get('user.profile.1'));

        $this->assertTrue($service->deleteMultiple([]));
        $this->assertTrue($service->invalidateTags([]));
        $this->assertTrue($service->clear());
        $this->assertNull($service->get('user.profile.1'));
    }
}
