<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251124100100;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251124100100Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251124100100(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_medical_record_intervention_table', $migration->getDescription());

        $schema = new Schema();
        $ref_intervention_codes = $schema->createTable('intervention_codes');
        $ref_intervention_codes->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_intervention_codes->setPrimaryKey(['id']);
        $ref_medical_records = $schema->createTable('medical_records');
        $ref_medical_records->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_medical_records->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('medical_record_intervention'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('medical_record_intervention'));
    }
}
