<?php

/*
 *
 *                      _
 *   _ __ ___   ___  __| | ___ ___  _ __ ___       _   _  __ _
 *  | '_ ` _ \ / _ \/ _` |/ __/ _ \| '__/ _ \_____| | | |/ _` |
 *  | | | | | |  __/ (_| | (_| (_) | | |  __/_____| |_| | (_| |
 *  |_| |_| |_|\___|\__,_|\___\___/|_|  \___|      \__,_|\__,_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author MedCore Ukraine
 * @link https://medcore.pp.ua/
 *
 *
 */

namespace MedCore\Core\Domain\Kpi;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use MedCore\Core\Infrastructure\Cache\CacheService;

class KpiRepository extends EntityRepository
{
    public const CACHE_TTL = 600;
    public const CACHE_TAG = 'kpi_definitions';

    private ?CacheService $cacheService;

    public function __construct(EntityManagerInterface $entityManager, ?CacheService $cacheService = null)
    {
        parent::__construct($entityManager, $entityManager->getClassMetadata(KpiDefinition::class));
        $this->cacheService = $cacheService;
    }

    // --- KPI Definitions ---
    public function findAllKpiDefinitions() : array
    {
        $query = fn () : array => $this->createQueryBuilder('k')
            ->orderBy('k.name', 'ASC')
            ->getQuery()
            ->getArrayResult();

        if (null !== $this->cacheService) {
            return $this->cacheService->remember(
                'kpi.definitions.all',
                $query,
                self::CACHE_TTL,
                [self::CACHE_TAG]
            );
        }

        return $query();
    }

    public function findActiveKpiDefinitions() : array
    {
        $query = fn () : array => $this->createQueryBuilder('k')
            ->where('k.is_active = 1')
            ->orderBy('k.name', 'ASC')
            ->getQuery()
            ->getArrayResult();

        if (null !== $this->cacheService) {
            return $this->cacheService->remember(
                'kpi.definitions.active',
                $query,
                self::CACHE_TTL,
                [self::CACHE_TAG]
            );
        }

        return $query();
    }

    public function findKpiDefinitionById(int $id) : ?array
    {
        $query = function () use ($id) : ?array {
            $result = $this->createQueryBuilder('k')
                ->where('k.id = :id')
                ->setParameter('id', $id)
                ->getQuery()
                ->getArrayResult();

            return $result ? $result[0] : null;
        };

        if (null !== $this->cacheService) {
            return $this->cacheService->remember(
                'kpi.definition.' . $id,
                $query,
                self::CACHE_TTL,
                [self::CACHE_TAG]
            );
        }

        return $query();
    }

    public function saveKpiDefinition(array $data) : ?int
    {
        $em = $this->getEntityManager();
        try {
            $kpi = new KpiDefinition();
            $kpi->setName($data['name']);
            if (isset($data['description'])) {
                $kpi->setDescription($data['description']);
            }
            $kpi->setKpiType($data['kpi_type']);
            if (isset($data['target_value'])) {
                $kpi->setTargetValue((float)$data['target_value']);
            }
            if (isset($data['unit'])) {
                $kpi->setUnit($data['unit']);
            }
            $kpi->setIsActive((bool)($data['is_active'] ?? true));
            $kpi->setPeriod($data['period'] ?? 'day');

            $em->persist($kpi);
            $em->flush();

            $this->cacheService?->invalidateTags([self::CACHE_TAG]);

            return $kpi->getId();
        } catch (\Exception $e) {
            return null;
        }
    }

    public function updateKpiDefinition(int $id, array $data) : bool
    {
        $em = $this->getEntityManager();
        try {
            $kpi = $this->find($id);
            if (! $kpi) {
                return false;
            }

            $kpi->setName($data['name']);
            if (array_key_exists('description', $data)) {
                $kpi->setDescription($data['description']);
            }
            $kpi->setKpiType($data['kpi_type']);
            if (array_key_exists('target_value', $data)) {
                $kpi->setTargetValue((string)$data['target_value']);
            }
            if (array_key_exists('unit', $data)) {
                $kpi->setUnit($data['unit']);
            }
            $kpi->setIsActive((bool)($data['is_active'] ?? true));
            $kpi->setPeriod($data['period'] ?? 'day');

            $em->flush();
            $this->cacheService?->invalidateTags([self::CACHE_TAG]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function deleteKpiDefinition(int $id) : bool
    {
        $em = $this->getEntityManager();
        try {
            $kpi = $this->find($id);
            if (! $kpi) {
                return false;
            }

            $em->remove($kpi);
            $em->flush();
            $this->cacheService?->invalidateTags([self::CACHE_TAG]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
