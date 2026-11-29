<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251129100001;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251129100001Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251129100001(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_patient_insurance_policies_table', $migration->getDescription());

        $schema = new Schema();
        $ref_insurance_companies = $schema->createTable('insurance_companies');
        $ref_insurance_companies->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_insurance_companies->setPrimaryKey(['id']);
        $ref_patients = $schema->createTable('patients');
        $ref_patients->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_patients->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('patient_insurance_policies'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('patient_insurance_policies'));
    }
}
