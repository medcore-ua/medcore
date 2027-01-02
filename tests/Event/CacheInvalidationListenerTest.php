<?php

namespace App\Tests\Event;

use MedCore\Core\Domain\Dashboard\KpiCalculatorService;
use MedCore\Core\Domain\Kpi\KpiRepository;
use MedCore\Core\Domain\Kpi\KpiResultRepository;
use MedCore\Core\Event\EntityChangedEvent;
use MedCore\Core\Event\Listener\CacheInvalidationListener;
use MedCore\Core\Infrastructure\Cache\CacheService;
use PHPUnit\Framework\TestCase;

class CacheInvalidationListenerTest extends TestCase
{
    public function testSubscribesToEntityChangedEvent() : void
    {
        $this->assertSame(
            [EntityChangedEvent::class => 'onEntityChanged'],
            CacheInvalidationListener::getSubscribedEvents()
        );
    }

    public function testAppointmentChangeInvalidatesAppointmentAndDependentKpiCaches() : void
    {
        $cacheService = new CacheService();
        $cacheService->set('appointment.15', ['id' => 15], 300, ['appointment']);
        $cacheService->set('kpi.value.appointments_count.2026-11-28.2026-11-28', 12.0, 300, [
            KpiCalculatorService::CACHE_TAG,
            'kpi_type_appointments_count',
        ]);
        $cacheService->set('kpi.results.latest.2.day', ['calculated_value' => 12.0], 300, [
            KpiResultRepository::CACHE_TAG,
        ]);
        $cacheService->set('kpi.definitions.active', [['id' => 2]], 600, [
            KpiRepository::CACHE_TAG,
        ]);

        $listener = new CacheInvalidationListener($cacheService);
        $listener->onEntityChanged(new EntityChangedEvent('appointment', 15, 'update'));

        $this->assertNull($cacheService->get('appointment.15'));
        $this->assertNull($cacheService->get('kpi.value.appointments_count.2026-11-28.2026-11-28'));
        $this->assertNull($cacheService->get('kpi.results.latest.2.day'));
        $this->assertSame([['id' => 2]], $cacheService->get('kpi.definitions.active'));
    }

    public function testGenericEntityChangeInvalidatesEntityKeyAndTagOnly() : void
    {
        $cacheService = new CacheService();
        $cacheService->set('lab_order.8', ['id' => 8], 300);
        $cacheService->set('lab_order.pending_list', [['id' => 8]], 300, ['lab_order']);
        $cacheService->set('user.3', ['id' => 3], 300, ['user']);

        $listener = new CacheInvalidationListener($cacheService);
        $listener->onEntityChanged(new EntityChangedEvent('lab_order', 8, 'create'));

        $this->assertNull($cacheService->get('lab_order.8'));
        $this->assertNull($cacheService->get('lab_order.pending_list'));
        $this->assertSame(['id' => 3], $cacheService->get('user.3'));
    }
}
