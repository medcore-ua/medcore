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

namespace MedCore\Core;

/**
 * Locations that a framework integration has to register.
 */
final class MedCoreCore
{
    /** @return array<string, string> namespace => directory of Doctrine entities */
    public static function entityNamespaces() : array
    {
        return [
            'MedCore\\Core\\Domain' => __DIR__ . '/Domain',
            'MedCore\\Core\\Entity' => __DIR__ . '/Entity',
        ];
    }

    public static function migrationsPath() : string
    {
        return dirname(__DIR__) . '/migrations';
    }
}
