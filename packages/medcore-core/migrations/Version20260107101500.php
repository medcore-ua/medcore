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
use Doctrine\Migrations\AbstractMigration;

final class Version20260107101500 extends AbstractMigration
{
    public function getDescription() : string
    {
        return 'remove_department_text_from_employees_table';
    }

    public function up(Schema $schema) : void
    {
        $table = $schema->getTable('employees');
        if ($table->hasColumn('department')) {
            $table->dropColumn('department');
        }
    }

    public function down(Schema $schema) : void
    {
        $table = $schema->getTable('employees');
        $table->addColumn('department', 'string', ['length' => 100, 'notnull' => false]);
    }
}
