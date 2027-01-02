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

namespace MedCore\Bridge\Laravel;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Repository\RepositoryFactory;
use Illuminate\Contracts\Container\Container;

/**
 * Lets $entityManager->getRepository() build repositories that have extra dependencies.
 */
final class ContainerRepositoryFactory implements RepositoryFactory
{
    private array $repositories = [];

    public function __construct(private readonly Container $container)
    {
    }

    public function getRepository(EntityManagerInterface $entityManager, string $entityName) : EntityRepository
    {
        $metadata = $entityManager->getClassMetadata($entityName);
        $class = $metadata->customRepositoryClassName;

        return $this->repositories[$metadata->name] ??= null === $class
            ? new EntityRepository($entityManager, $metadata)
            : $this->container->make($class, ['entityManager' => $entityManager]);
    }
}
