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

namespace App\Event\Listener;

use App\Domain\Dashboard\KpiCalculatorService;
use App\Domain\Kpi\KpiRepository;
use App\Domain\Kpi\KpiResultRepository;
use App\Event\EntityChangedEvent;
use App\Infrastructure\Cache\CacheService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class CacheInvalidationListener implements EventSubscriberInterface
{
    private const ENTITY_DEPENDENT_TAGS = [
        'appointment' => [
            'appointment',
            KpiCalculatorService::CACHE_TAG,
            'kpi_type_appointments_count',
            'kpi_type_doctor_utilization',
            'kpi_type_readmission_rate',
            KpiResultRepository::CACHE_TAG,
        ],
        'invoice' => [
            'invoice',
            KpiCalculatorService::CACHE_TAG,
            'kpi_type_revenue_generated',
            KpiResultRepository::CACHE_TAG,
        ],
        'patient' => [
            'patient',
            KpiCalculatorService::CACHE_TAG,
            'kpi_type_readmission_rate',
            KpiResultRepository::CACHE_TAG,
        ],
        'kpi_definition' => [
            'kpi_definition',
            KpiRepository::CACHE_TAG,
            KpiCalculatorService::CACHE_TAG,
        ],
        'kpi_result' => [
            'kpi_result',
            KpiResultRepository::CACHE_TAG,
        ],
    ];

    private CacheService $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public static function getSubscribedEvents() : array
    {
        return [
            EntityChangedEvent::class => 'onEntityChanged',
        ];
    }

    public function onEntityChanged(EntityChangedEvent $event) : void
    {
        $this->cacheService->delete(sprintf('%s.%d', $event->entityType, $event->entityId));

        $tags = self::ENTITY_DEPENDENT_TAGS[$event->entityType] ?? [$event->entityType];
        $this->cacheService->invalidateTags($tags);
    }
}
