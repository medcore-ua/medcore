<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251129100002;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251129100002Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251129100002(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_claims_table', $migration->getDescription());

        $schema = new Schema();
        $ref_invoices = $schema->createTable('invoices');
        $ref_invoices->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_invoices->setPrimaryKey(['id']);
        $ref_patient_insurance_policies = $schema->createTable('patient_insurance_policies');
        $ref_patient_insurance_policies->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_patient_insurance_policies->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('claims'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('claims'));
    }
}
