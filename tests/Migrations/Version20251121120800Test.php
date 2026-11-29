<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121120800;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121120800Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121120800(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_invoices_table', $migration->getDescription());

        $schema = new Schema();
        $ref_appointments = $schema->createTable('appointments');
        $ref_appointments->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_appointments->setPrimaryKey(['id']);
        $ref_medical_records = $schema->createTable('medical_records');
        $ref_medical_records->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_medical_records->setPrimaryKey(['id']);
        $ref_patients = $schema->createTable('patients');
        $ref_patients->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_patients->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('invoices'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('invoices'));
    }
}
