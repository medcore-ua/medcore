<?php

namespace App\Tests\Domain\Dashboard;

use MedCore\Core\Domain\Appointment\AppointmentRepository;
use MedCore\Core\Domain\Billing\InvoiceRepository;
use MedCore\Core\Domain\Dashboard\KpiCalculatorService;
use MedCore\Core\Domain\Kpi\KpiRepository;
use MedCore\Core\Domain\Kpi\KpiResultRepository;
use MedCore\Core\Domain\MedicalRecord\MedicalRecordRepository;
use MedCore\Core\Domain\User\UserRepository;
use MedCore\Core\Infrastructure\Lock\LockAcquisitionException;
use MedCore\Core\Infrastructure\Lock\LockManager;
use MedCore\Bundle\Lock\SymfonyLockProvider;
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
        $lockManager = new LockManager(new SymfonyLockProvider($factory));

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
