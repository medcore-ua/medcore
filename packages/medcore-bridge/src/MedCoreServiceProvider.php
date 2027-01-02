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

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\UnderscoreNamingStrategy;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Proxy\ProxyFactory;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Cache\LockProvider as LaravelLockProviderContract;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use MedCore\Bridge\Laravel\Auth\DoctrineUserProvider;
use MedCore\Bridge\Laravel\Auth\GateRegistrar;
use MedCore\Bridge\Laravel\Cache\DoctrineCachePoolFactory;
use MedCore\Bridge\Laravel\Cache\LaravelCacheStore;
use MedCore\Bridge\Laravel\Console\MigrateCommand;
use MedCore\Bridge\Laravel\Lock\LaravelLockProvider;
use MedCore\Core\Contract\CurrentPatientProvider;
use MedCore\Core\Contract\CacheStore;
use MedCore\Core\Contract\LockProvider;
use MedCore\Core\Contract\MessageDispatcher;
use MedCore\Core\Event\Listener\AuditLogger;
use MedCore\Core\Event\Listener\CacheInvalidationListener;
use MedCore\Core\Event\Listener\EmailNotifier;
use MedCore\Core\Event\Listener\PatientNotificationListener;
use MedCore\Core\Infrastructure\Cache\CacheService;
use MedCore\Core\MedCoreCore;
use MedCore\Core\Shared\Service\AttachmentService;
use Psr\Cache\CacheItemPoolInterface;
use Psr\EventDispatcher\EventDispatcherInterface;

final class MedCoreServiceProvider extends ServiceProvider
{
    private const SUBSCRIBERS = [
        AuditLogger::class,
        CacheInvalidationListener::class,
        EmailNotifier::class,
        PatientNotificationListener::class,
    ];

    public function register() : void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/medcore.php', 'medcore');

        // Scoped: a fresh EntityManager for every request and queued job.
        $this->app->scoped(EntityManagerInterface::class, fn (Application $app) => $this->createEntityManager($app));

        $this->app->bind(EventDispatcherInterface::class, LaravelEventDispatcher::class);
        $this->app->bind(MessageDispatcher::class, LaravelMessageDispatcher::class);
        $this->app->bind(CurrentPatientProvider::class, SessionCurrentPatientProvider::class);

        $this->app->singleton(CacheStore::class, fn (Application $app) => new LaravelCacheStore(
            $app['cache']->store($app['config']['medcore.cache_store'] ?? null)
        ));
        $this->app->singleton(CacheService::class, fn (Application $app) => new CacheService(
            $app->make(CacheStore::class)
        ));
        $this->app->singleton(CacheItemPoolInterface::class, fn (Application $app) => DoctrineCachePoolFactory::createFromDsn(
            $app['config']['medcore.doctrine_cache_dsn'],
            'medcore_doctrine'
        ));
        $this->app->singleton(LockProvider::class, function (Application $app) : LockProvider {
            $storeName = $app['config']['medcore.lock_store'] ?? $app['config']['cache.default'];
            $store = $app['cache']->store($storeName)->getStore();
            if (! $store instanceof LaravelLockProviderContract) {
                throw new \LogicException(sprintf('The Laravel cache store "%s" does not support locks.', $storeName));
            }

            return new LaravelLockProvider($store);
        });
        $this->app->when(AttachmentService::class)
            ->needs('$uploadDir')
            ->give(fn (Application $app) => $app['config']['medcore.upload_dir']);
    }

    public function boot() : void
    {
        $this->publishes([__DIR__ . '/../config/medcore.php' => $this->app->configPath('medcore.php')], 'medcore-config');

        foreach (self::SUBSCRIBERS as $subscriber) {
            foreach ($subscriber::getSubscribedEvents() as $event => $method) {
                $this->app['events']->listen($event, [$subscriber, $method]);
            }
        }

        (new GateRegistrar($this->app))->register($this->app->make(Gate::class));

        $this->app['auth']->provider('medcore', fn (Application $app) => new DoctrineUserProvider($app));

        if ($this->app->runningInConsole()) {
            $this->commands([MigrateCommand::class]);
        }
    }

    private function createEntityManager(Application $app) : EntityManagerInterface
    {
        $name = $app['config']['medcore.connection'] ?? $app['config']['database.default'];

        $config = ORMSetup::createAttributeMetadataConfiguration(
            array_values(MedCoreCore::entityNamespaces()),
            (bool) $app['config']['app.debug'],
            $app['config']['medcore.proxy_dir'],
            // Passed explicitly: otherwise Doctrine picks Redis or Memcached on localhost by itself.
            $app->make(CacheItemPoolInterface::class)
        );
        // Laravel has no build step that would generate proxies ahead of time.
        $config->setAutoGenerateProxyClasses(ProxyFactory::AUTOGENERATE_FILE_NOT_EXISTS);
        $config->setNamingStrategy(new UnderscoreNamingStrategy(CASE_LOWER));
        $config->setRepositoryFactory(new ContainerRepositoryFactory($app));

        return new EntityManager(
            DriverManager::getConnection(ConnectionParameters::from($app['config']['database.connections.' . $name]), $config),
            $config
        );
    }
}
