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

final class Version20260105230000 extends AbstractMigration
{
    public function getDescription() : string
    {
        return 'update_employees_add_department_id';
    }

    public function up(Schema $schema) : void
    {
        $table = $schema->getTable('employees');
        $table->addColumn('department_id', 'integer', ['unsigned' => true, 'notnull' => false]);
        $table->addForeignKeyConstraint(
            'departments',
            ['department_id'],
            ['id'],
            ['onDelete' => 'SET NULL', 'onUpdate' => 'NO_ACTION'],
            'fk_employees_department_id'
        );

        $this->addSql("
            UPDATE employees e 
            SET e.department_id = (
                SELECT d.id FROM departments d 
                WHERE LOWER(TRIM(d.name)) = LOWER(TRIM(e.department)) 
                LIMIT 1
            )
            WHERE e.department IS NOT NULL 
            AND e.department != ''
            AND e.department_id IS NULL
        ");
    }

    public function down(Schema $schema) : void
    {
        $table = $schema->getTable('employees');
        $table->removeForeignKey('fk_employees_department_id');
        $table->dropColumn('department_id');
    }
}
