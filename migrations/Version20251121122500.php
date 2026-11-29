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

final class Version20251121122500 extends AbstractMigration
{
    public function getDescription() : string
    {
        return 'add_type_to_invoices_table';
    }

    public function up(Schema $schema) : void
    {
        $this->addSql('ALTER TABLE invoices ADD type ENUM(\'invoice\', \'inventory_cost\', \'inventory_revenue\') DEFAULT \'invoice\' NOT NULL AFTER status');
    }

    public function down(Schema $schema) : void
    {
        $this->addSql('ALTER TABLE invoices DROP type');
    }
}
