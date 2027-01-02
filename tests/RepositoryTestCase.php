<?php

namespace App\Tests;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\QueryBuilder;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

abstract class RepositoryTestCase extends TestCase
{
    /** @var EntityManagerInterface&MockObject */
    protected $entityManager;

    /** @var ManagerRegistry&MockObject */
    protected $managerRegistry;

    protected function setUp() : void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
    }

    protected function createMockEntityManager(string $entityClass) : EntityManagerInterface&MockObject
    {
        $this->entityManager->method('getClassMetadata')
            ->with($entityClass)
            ->willReturn(new ClassMetadata($entityClass));

        return $this->entityManager;
    }

    protected function createMockQueryBuilder(mixed $result = null, bool $isSingleResult = false) : QueryBuilder&MockObject
    {
        $queryBuilder = $this->createMock(QueryBuilder::class);
        $query = $this->createMock(\Doctrine\ORM\Query::class);

        if ($isSingleResult) {
            $query->method('getOneOrNullResult')->willReturn($result);
            $query->method('getSingleScalarResult')->willReturn($result);
        } else {
            $query->method('getResult')->willReturn($result ?? []);
            $query->method('getArrayResult')->willReturn($result ?? []);
            $query->method('getSingleColumnResult')->willReturn($result ?? []);
        }
        $query->method('execute')->willReturn($result ?? true);

        $queryBuilder->method('getQuery')->willReturn($query);

        // Allow method chaining
        $queryBuilder->method('select')->willReturnSelf();
        $queryBuilder->method('addSelect')->willReturnSelf();
        $queryBuilder->method('from')->willReturnSelf();
        $queryBuilder->method('where')->willReturnSelf();
        $queryBuilder->method('andWhere')->willReturnSelf();
        $queryBuilder->method('orWhere')->willReturnSelf();
        $queryBuilder->method('setParameter')->willReturnSelf();
        $queryBuilder->method('orderBy')->willReturnSelf();
        $queryBuilder->method('addOrderBy')->willReturnSelf();
        $queryBuilder->method('leftJoin')->willReturnSelf();
        $queryBuilder->method('innerJoin')->willReturnSelf();
        $queryBuilder->method('join')->willReturnSelf();
        $queryBuilder->method('setMaxResults')->willReturnSelf();
        $queryBuilder->method('groupBy')->willReturnSelf();
        $queryBuilder->method('having')->willReturnSelf();
        $queryBuilder->method('update')->willReturnSelf();
        $queryBuilder->method('set')->willReturnSelf();

        $this->entityManager->method('createQueryBuilder')->willReturn($queryBuilder);

        return $queryBuilder;
    }
}
