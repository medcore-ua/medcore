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

namespace MedCore\Bundle\DependencyInjection;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Turns core subscribers into Symfony event listeners.
 */
final class RegisterSubscribersPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container) : void
    {
        foreach (array_keys($container->findTaggedServiceIds('medcore.subscriber')) as $id) {
            $definition = $container->getDefinition($id);
            foreach ($definition->getClass()::getSubscribedEvents() as $event => $method) {
                $definition->addTag('kernel.event_listener', ['event' => $event, 'method' => $method]);
            }
        }
    }
}
