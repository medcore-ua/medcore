<?php

namespace App\Tests\Domain\Kpi;

use App\Domain\Kpi\KpiDefinition;
use App\Domain\Kpi\KpiRepository;
use App\Infrastructure\Cache\CacheService;
use App\Tests\RepositoryTestCase;

class KpiRepositoryCacheTest extends RepositoryTestCase
{
    public function testQueriesAreCachedAndInvalidatedOnMutations() : void
    {
        $registry = $this->createMockManagerRegistry(KpiDefinition::class);
        $this->createMockQueryBuilder([['id' => 1, 'name' => 'Revenue']]);

        $cache = new CacheService();
        $repository = new KpiRepository($registry, $cache);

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
        $registry = $this->createMockManagerRegistry(KpiDefinition::class);
        $this->createMockQueryBuilder([['id' => 2, 'name' => 'Utilization']]);

        $repository = new KpiRepository($registry);

        $this->assertSame([['id' => 2, 'name' => 'Utilization']], $repository->findAllKpiDefinitions());
        $this->assertSame([['id' => 2, 'name' => 'Utilization']], $repository->findActiveKpiDefinitions());
        $this->assertSame(['id' => 2, 'name' => 'Utilization'], $repository->findKpiDefinitionById(2));
    }
}
