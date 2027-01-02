<?php

namespace App\Tests\Domain\Dashboard;

use MedCore\Core\Domain\Appointment\AppointmentRepository;
use MedCore\Core\Domain\Billing\InvoiceRepository;
use MedCore\Core\Domain\Dashboard\KpiCalculatorService;
use MedCore\Core\Domain\Kpi\KpiRepository;
use MedCore\Core\Domain\Kpi\KpiResultRepository;
use MedCore\Core\Domain\MedicalRecord\MedicalRecordRepository;
use MedCore\Core\Domain\User\UserRepository;
use MedCore\Core\Infrastructure\Cache\CacheService;
use PHPUnit\Framework\TestCase;

class KpiCalculatorServiceCacheTest extends TestCase
{
    public function testCalculateAndStoreAllReusesCachedKpiValuesUntilInvalidated() : void
    {
        $kpiRepository = $this->createMock(KpiRepository::class);
        $kpiRepository->method('findActiveKpiDefinitions')
            ->willReturn([
                [
                    'id' => 1,
                    'kpi_type' => 'revenue_generated',
                    'period' => 'day',
                ],
                [
                    'id' => 2,
                    'kpi_type' => 'appointments_count',
                    'period' => 'day',
                ],
            ]);

        $invoiceRepository = $this->createMock(InvoiceRepository::class);
        $invoiceRepository->expects($this->exactly(2))
            ->method('sumRevenueForPeriod')
            ->with('2026-11-28', '2026-11-28')
            ->willReturnOnConsecutiveCalls(12500.0, 18900.0);

        $appointmentRepository = $this->createMock(AppointmentRepository::class);
        $appointmentRepository->expects($this->once())
            ->method('countScheduledByRange')
            ->with('2026-11-28', '2026-11-28')
            ->willReturn(15);

        $savedValues = [];
        $kpiResultRepository = $this->createMock(KpiResultRepository::class);
        $kpiResultRepository->method('save')
            ->willReturnCallback(static function (array $data) use (&$savedValues) : int {
                $savedValues[] = [$data['kpi_id'], $data['calculated_value']];

                return 1;
            });

        $cacheService = new CacheService();

        $service = new KpiCalculatorService(
            $kpiRepository,
            $kpiResultRepository,
            $appointmentRepository,
            $invoiceRepository,
            $this->createMock(UserRepository::class),
            $this->createMock(MedicalRecordRepository::class),
            null,
            $cacheService
        );

        // First run computes both values and caches them
        $service->calculateAndStoreAll('2026-11-28');
        // Second run reuses both cached values without querying repositories again
        $service->calculateAndStoreAll('2026-11-28');

        // Invalidate only revenue_generated; appointments_count remains cached
        $service->invalidateCache('revenue_generated');
        $service->calculateAndStoreAll('2026-11-28');

        $this->assertSame([
            [1, 12500.0],
            [2, 15.0],
            [1, 12500.0],
            [2, 15.0],
            [1, 18900.0],
            [2, 15.0],
        ], $savedValues);

        // Invalidate all KPI cache tags
        $service->invalidateCache();
    }

    public function testCalculateAndStoreAllWithoutLockOrCacheAndSkipsNullValues() : void
    {
        $kpiRepository = $this->createMock(KpiRepository::class);
        $kpiRepository->method('findActiveKpiDefinitions')
            ->willReturn([
                [
                    'id' => 10,
                    'kpi_type' => 'unknown_kpi_type',
                    'period' => 'day',
                ],
                [
                    'id' => 11,
                    'kpi_type' => 'doctor_utilization',
                    'period' => 'week',
                ],
                [
                    'id' => 12,
                    'kpi_type' => 'readmission_rate',
                    'period' => 'month',
                ],
            ]);

        $appointmentRepository = $this->createMock(AppointmentRepository::class);
        $appointmentRepository->method('sumBookedHoursByRange')->willReturn(40.0);
        $appointmentRepository->method('countDistinctDoctorsByRange')->willReturn(1);
        $appointmentRepository->method('countDistinctPatientsByRange')->willReturn(20);
        $appointmentRepository->method('countReadmittedPatients')->willReturn(2);

        $kpiResultRepository = $this->createMock(KpiResultRepository::class);
        $kpiResultRepository->expects($this->exactly(2))->method('save');

        $service = new KpiCalculatorService(
            $kpiRepository,
            $kpiResultRepository,
            $appointmentRepository,
            $this->createMock(InvoiceRepository::class),
            $this->createMock(UserRepository::class),
            $this->createMock(MedicalRecordRepository::class)
        );

        $service->invalidateCache();
        $service->calculateAndStoreAll('2026-11-28');
    }
}
