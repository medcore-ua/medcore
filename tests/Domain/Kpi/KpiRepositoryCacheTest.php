<?php

namespace App\Tests\Domain\Kpi;

use MedCore\Core\Domain\Kpi\KpiDefinition;
use MedCore\Core\Domain\Kpi\KpiRepository;
use MedCore\Core\Infrastructure\Cache\CacheService;
use App\Tests\RepositoryTestCase;

class KpiRepositoryCacheTest extends RepositoryTestCase
{
    public function testQueriesAreCachedAndInvalidatedOnMutations() : void
    {
        $entityManager = $this->createMockEntityManager(KpiDefinition::class);
        $this->createMockQueryBuilder([['id' => 1, 'name' => 'Revenue']]);

        $cache = new CacheService();
        $repository = new KpiRepository($entityManager, $cache);

        $this->assertSame([['id' => 1, 'name' => 'Revenue']], $repository->findAllKpiDefinitions());
        $this->assertSame([['id' => 1, 'name' => 'Revenue']], $repository->findActiveKpiDefinitions());
        $this->assertSame(['id' => 1, 'name' => 'Revenue'], $repository->findKpiDefinitionById(1));

        // Verify cached entries exist
        $this->assertSame([['id' => 1, 'name' => 'Revenue']], $cache->get('kpi.definitions.all'));
        $this->assertSame([['id' => 1, 'name' => 'Revenue']], $cache->get('kpi.definitions.active'));
        $this->assertSame(['id' => 1, 'name' => 'Revenue'], $cache->get('kpi.definition.1'));

        $repository->saveKpiDefinition([
            'name' => 'Appointments',
            'kpi_type' => 'appointments_count',
            'period' => 'day',
        ]);
        $this->assertNull($cache->get('kpi.definitions.all'));

        $existing = new KpiDefinition();
        $this->entityManager->method('find')->willReturn($existing);

        $cache->set('kpi.definitions.active', [['id' => 1]], 600, [KpiRepository::CACHE_TAG]);
        $this->assertTrue($repository->updateKpiDefinition(1, [
            'name' => 'Updated Revenue',
            'kpi_type' => 'revenue_generated',
        ]));
        $this->assertNull($cache->get('kpi.definitions.active'));

        $cache->set('kpi.definition.1', ['id' => 1], 600, [KpiRepository::CACHE_TAG]);
        $this->assertTrue($repository->deleteKpiDefinition(1));
        $this->assertNull($cache->get('kpi.definition.1'));
    }

    public function testQueriesExecuteDirectlyWhenCacheServiceIsNull() : void
    {
        $entityManager = $this->createMockEntityManager(KpiDefinition::class);
        $this->createMockQueryBuilder([['id' => 2, 'name' => 'Utilization']]);

        $repository = new KpiRepository($entityManager);

        $this->assertSame([['id' => 2, 'name' => 'Utilization']], $repository->findAllKpiDefinitions());
        $this->assertSame([['id' => 2, 'name' => 'Utilization']], $repository->findActiveKpiDefinitions());
        $this->assertSame(['id' => 2, 'name' => 'Utilization'], $repository->findKpiDefinitionById(2));
    }
}
