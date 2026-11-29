<?php

namespace App\Tests\Domain\Dashboard;

use App\Domain\Appointment\AppointmentRepository;
use App\Domain\Billing\InvoiceRepository;
use App\Domain\Dashboard\KpiCalculatorService;
use App\Domain\Kpi\KpiRepository;
use App\Domain\Kpi\KpiResultRepository;
use App\Domain\MedicalRecord\MedicalRecordRepository;
use App\Domain\User\UserRepository;
use App\Infrastructure\Lock\LockAcquisitionException;
use App\Infrastructure\Lock\LockManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\Store\InMemoryStore;

class KpiCalculatorServiceLockTest extends TestCase
{
    public function testCalculateAndStoreAllAcquiresAndReleasesDateScopedLock() : void
    {
        $kpiRepository = $this->createMock(KpiRepository::class);
        $kpiRepository->expects($this->once())
            ->method('findActiveKpiDefinitions')
            ->willReturn([]);

        $factory = new LockFactory(new InMemoryStore());
        $lockManager = new LockManager($factory);

        $service = new KpiCalculatorService(
            $kpiRepository,
            $this->createMock(KpiResultRepository::class),
            $this->createMock(AppointmentRepository::class),
            $this->createMock(InvoiceRepository::class),
            $this->createMock(UserRepository::class),
            $this->createMock(MedicalRecordRepository::class),
            $lockManager
        );

        $service->calculateAndStoreAll('2026-11-28');

        $probe = $factory->createLock('kpi_calculation_2026-11-28');
        $this->assertTrue($probe->acquire(false));
        $probe->release();
    }

    public function testCalculateAndStoreAllThrowsWhenDateLockIsAlreadyHeld() : void
    {
        $kpiRepository = $this->createMock(KpiRepository::class);
        $kpiRepository->expects($this->never())->method('findActiveKpiDefinitions');

        $lockManager = $this->createMock(LockManager::class);
        $lockManager->expects($this->once())
            ->method('run')
            ->with(
                'kpi_calculation_2026-11-28',
                $this->isType('callable'),
                KpiCalculatorService::LOCK_TTL,
                KpiCalculatorService::LOCK_MAX_RETRIES,
                KpiCalculatorService::LOCK_RETRY_DELAY_MS
            )
            ->willThrowException(new LockAcquisitionException('Locked'));

        $service = new KpiCalculatorService(
            $kpiRepository,
            $this->createMock(KpiResultRepository::class),
            $this->createMock(AppointmentRepository::class),
            $this->createMock(InvoiceRepository::class),
            $this->createMock(UserRepository::class),
            $this->createMock(MedicalRecordRepository::class),
            $lockManager
        );

        $this->expectException(LockAcquisitionException::class);

        $service->calculateAndStoreAll('2026-11-28');
    }
}
