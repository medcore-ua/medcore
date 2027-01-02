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

use InvalidArgumentException;

/**
 * Translates a Laravel database connection into Doctrine DBAL parameters.
 */
final class ConnectionParameters
{
    public static function from(array $connection) : array
    {
        $driver = match ($connection['driver'] ?? null) {
            'mysql', 'mariadb' => 'pdo_mysql',
            default => throw new InvalidArgumentException('MedCore requires a MySQL or MariaDB connection.'),
        };

        return array_filter([
            'driver' => $driver,
            'host' => $connection['host'] ?? null,
            'port' => isset($connection['port']) ? (int) $connection['port'] : null,
            'dbname' => $connection['database'] ?? null,
            'user' => $connection['username'] ?? null,
            'password' => $connection['password'] ?? null,
            'unix_socket' => $connection['unix_socket'] ?? null,
            'charset' => $connection['charset'] ?? 'utf8mb4',
        ], static fn ($value) => null !== $value && '' !== $value);
    }
}
