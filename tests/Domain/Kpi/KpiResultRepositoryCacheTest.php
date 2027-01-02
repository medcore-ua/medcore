<?php

namespace App\Tests\Domain\Kpi;

use MedCore\Core\Domain\Kpi\KpiResult;
use MedCore\Core\Domain\Kpi\KpiResultRepository;
use MedCore\Core\Infrastructure\Cache\CacheService;
use App\Tests\RepositoryTestCase;
use Doctrine\ORM\Persisters\Entity\EntityPersister;
use Doctrine\ORM\UnitOfWork;

class KpiResultRepositoryCacheTest extends RepositoryTestCase
{
    public function testFindLatestResultCachesByPeriodAndSaveInvalidatesTag() : void
    {
        $entityManager = $this->createMockEntityManager(KpiResult::class);
        $this->createMockQueryBuilder([['id' => 10, 'calculated_value' => 42.5]]);

        $persister = $this->createMock(EntityPersister::class);
        $persister->method('load')->willReturn(null);
        $uow = $this->createMock(UnitOfWork::class);
        $uow->method('getEntityPersister')->willReturn($persister);
        $this->entityManager->method('getUnitOfWork')->willReturn($uow);

        $cache = new CacheService();
        $repository = new KpiResultRepository($entityManager, $cache);

        $this->assertSame(
            ['id' => 10, 'calculated_value' => 42.5],
            $repository->findLatestResult(1, 'day')
        );
        $this->assertSame(
            ['id' => 10, 'calculated_value' => 42.5],
            $repository->findLatestResult(1, 'week')
        );
        $this->assertSame(
            ['id' => 10, 'calculated_value' => 42.5],
            $repository->findLatestResult(1, 'month')
        );
        $this->assertSame(
            ['id' => 10, 'calculated_value' => 42.5],
            $repository->findLatestResult(1, 'custom')
        );

        $this->assertNotNull($cache->get('kpi.results.latest.1.day'));

        $repository->save([
            'kpi_id' => 1,
            'user_id' => 1,
            'period_start' => '2026-11-28',
            'period_end' => '2026-11-28',
            'calculated_value' => 55.0,
            'notes' => 'Auto',
        ]);

        $this->assertNull($cache->get('kpi.results.latest.1.day'));
    }

    public function testFindLatestResultWithoutCacheService() : void
    {
        $entityManager = $this->createMockEntityManager(KpiResult::class);
        $this->createMockQueryBuilder([['id' => 11, 'calculated_value' => 10.0]]);

        $repository = new KpiResultRepository($entityManager);

        $this->assertSame(
            ['id' => 11, 'calculated_value' => 10.0],
            $repository->findLatestResult(2, 'day')
        );
    }
}
