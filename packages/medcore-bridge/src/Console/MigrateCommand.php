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

namespace MedCore\Bridge\Laravel\Console;

use Doctrine\Migrations\Configuration\EntityManager\ExistingEntityManager;
use Doctrine\Migrations\Configuration\Migration\ConfigurationArray;
use Doctrine\Migrations\DependencyFactory;
use Doctrine\Migrations\MigratorConfiguration;
use Doctrine\ORM\EntityManagerInterface;
use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;
use MedCore\Core\MedCoreCore;

final class MigrateCommand extends Command
{
    use ConfirmableTrait;

    protected $signature = 'medcore:migrate {--force : Run in production without confirmation}';

    protected $description = 'Apply the MedCore database migrations';

    public function handle(EntityManagerInterface $entityManager) : int
    {
        if (! $this->confirmToProceed()) {
            return self::FAILURE;
        }

        $factory = DependencyFactory::fromEntityManager(
            new ConfigurationArray([
                'migrations_paths' => ['DoctrineMigrations' => MedCoreCore::migrationsPath()],
                'table_storage' => ['table_name' => 'doctrine_migration_versions'],
            ]),
            new ExistingEntityManager($entityManager)
        );

        $factory->getMetadataStorage()->ensureInitialized();
        $latest = $factory->getVersionAliasResolver()->resolveVersionAlias('latest');
        $plan = $factory->getMigrationPlanCalculator()->getPlanUntilVersion($latest);
        $factory->getMigrator()->migrate($plan, new MigratorConfiguration());

        $this->info(sprintf('Applied %d migration(s).', count($plan->getItems())));

        return self::SUCCESS;
    }
}
