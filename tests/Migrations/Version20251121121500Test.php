<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121121500;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121121500Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121121500(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_medical_record_icd_table', $migration->getDescription());

        $schema = new Schema();
        $ref_icd_codes = $schema->createTable('icd_codes');
        $ref_icd_codes->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_icd_codes->setPrimaryKey(['id']);
        $ref_medical_records = $schema->createTable('medical_records');
        $ref_medical_records->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_medical_records->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('medical_record_icd'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('medical_record_icd'));
    }
}
