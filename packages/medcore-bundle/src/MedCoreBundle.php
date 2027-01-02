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

namespace MedCore\Bundle;

use MedCore\Bundle\DependencyInjection\RegisterSubscribersPass;
use MedCore\Core\MedCoreCore;
use MedCore\Core\Security\RoleHierarchy;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class MedCoreBundle extends AbstractBundle
{
    public function build(ContainerBuilder $container) : void
    {
        parent::build($container);
        $container->addCompilerPass(new RegisterSubscribersPass());
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder) : void
    {
        $container->import('../config/services.php');
    }

    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder) : void
    {
        if ($builder->hasExtension('doctrine')) {
            $mappings = [];
            foreach (MedCoreCore::entityNamespaces() as $namespace => $directory) {
                $mappings['MedCore' . basename($directory)] = [
                    'is_bundle' => false,
                    'type' => 'attribute',
                    'dir' => $directory,
                    'prefix' => $namespace,
                ];
            }
            $builder->prependExtensionConfig('doctrine', ['orm' => ['mappings' => $mappings]]);
        }

        if ($builder->hasExtension('doctrine_migrations')) {
            $builder->prependExtensionConfig('doctrine_migrations', [
                'migrations_paths' => ['DoctrineMigrations' => MedCoreCore::migrationsPath()],
            ]);
        }

        if ($builder->hasExtension('security')) {
            $builder->prependExtensionConfig('security', ['role_hierarchy' => RoleHierarchy::MAP]);
        }
    }
}
