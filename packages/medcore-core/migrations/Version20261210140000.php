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

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261210140000 extends AbstractMigration
{
    public function getDescription() : string
    {
        return 'Align patient and appointment status columns with the treatment and approval workflows';
    }

    public function isTransactional() : bool
    {
        // MySQL implicitly commits ALTER TABLE statements.
        return ! $this->platform instanceof \Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
    }

    public function up(Schema $schema) : void
    {
        $updatedSchema = clone $schema;
        foreach (['patients' => 'new', 'appointments' => 'created'] as $table => $initialState) {
            $updatedSchema->getTable($table)->getColumn('status')
                ->setTypeName(Types::STRING)
                ->setColumnDefinition(null)
                ->setValues([])
                ->setLength(50)
                ->setDefault($initialState);
        }

        $manager = $this->connection->createSchemaManager();
        $diff = $manager->createComparator()->compareSchemas($schema, $updatedSchema);
        foreach ($this->platform->getAlterSchemaSQL($diff) as $sql) {
            $this->addSql($sql);
        }
        $this->addSql("UPDATE appointments SET status = 'created' WHERE status = 'scheduled'");
    }

    public function down(Schema $schema) : void
    {
        $this->throwIrreversibleMigrationException('Existing workflow states cannot be mapped back without losing information.');
    }
}
