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

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Doctrine\ORM\EntityRepository;
use MedCore\Bundle\Cache\SymfonyCacheStore;
use MedCore\Bundle\Context\SessionCurrentPatientProvider;
use MedCore\Bundle\Lock\SymfonyLockProvider;
use MedCore\Bundle\Messaging\MessengerDispatcher;
use MedCore\Bundle\Security\PolicyVoter;
use MedCore\Bundle\Security\SecurityAccessChecker;
use MedCore\Bundle\Security\DomainUserProvider;
use MedCore\Bundle\Security\DomainUserValueResolver;
use MedCore\Bundle\Validation\Constraint\UniqueValidator;
use MedCore\Core\Contract\CurrentPatientProvider;
use MedCore\Core\Contract\CacheStore;
use MedCore\Core\Contract\LockProvider;
use MedCore\Core\Contract\MessageDispatcher;
use MedCore\Core\Event\Listener\Subscriber;
use MedCore\Core\MedCoreCore;
use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\Policy;

return static function (ContainerConfigurator $container) : void {
    $services = $container->services()->defaults()->autowire()->autoconfigure();

    $services->instanceof(EntityRepository::class)->tag('doctrine.repository_service');
    $services->instanceof(Policy::class)->tag('medcore.policy');
    $services->instanceof(Subscriber::class)->tag('medcore.subscriber');

    $core = dirname((new \ReflectionClass(MedCoreCore::class))->getFileName());
    $services->load('MedCore\\Core\\', $core . '/')
        ->exclude([
            $core . '/MedCoreCore.php',
            $core . '/Entity/',
            $core . '/Message/',
            $core . '/Contract/',
            $core . '/Security/',
        ]);

    $services->get(\MedCore\Core\Shared\Service\AttachmentService::class)
        ->arg('$uploadDir', '%kernel.project_dir%/uploads');

    $services->load('MedCore\\Bundle\\MessageHandler\\', '../src/MessageHandler/');

    $services->set(SecurityAccessChecker::class);
    $services->alias(AccessChecker::class, SecurityAccessChecker::class);
    $services->set(MessengerDispatcher::class);
    $services->alias(MessageDispatcher::class, MessengerDispatcher::class);
    $services->set(SessionCurrentPatientProvider::class);
    $services->alias(CurrentPatientProvider::class, SessionCurrentPatientProvider::class);
    $services->set(SymfonyCacheStore::class)->arg('$pool', service('cache.app'));
    $services->alias(CacheStore::class, SymfonyCacheStore::class);
    $services->set(SymfonyLockProvider::class);
    $services->alias(LockProvider::class, SymfonyLockProvider::class);
    $services->set(PolicyVoter::class)->arg('$policies', tagged_iterator('medcore.policy'));
    $services->set(DomainUserProvider::class);
    $services->set(DomainUserValueResolver::class)
        ->tag('controller.argument_value_resolver', [
            'name' => DomainUserValueResolver::class,
            'priority' => 130,
        ]);
    $services->set(UniqueValidator::class)->tag('validator.constraint_validator');
};
