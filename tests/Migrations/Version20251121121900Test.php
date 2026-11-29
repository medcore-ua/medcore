<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121121900;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121121900Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121121900(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_prescriptions_table', $migration->getDescription());

        $schema = new Schema();
        $ref_medical_records = $schema->createTable('medical_records');
        $ref_medical_records->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_medical_records->setPrimaryKey(['id']);
        $ref_patients = $schema->createTable('patients');
        $ref_patients->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_patients->setPrimaryKey(['id']);
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('prescriptions'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('prescriptions'));
    }
}
