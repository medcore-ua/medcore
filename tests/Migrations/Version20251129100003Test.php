<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251129100003;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251129100003Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251129100003(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_insurance_amounts_to_invoices_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('invoices');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('invoices'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('invoices')->hasColumn('insurance_due'));
        $this->assertFalse($schema->getTable('invoices')->hasColumn('patient_due'));
    }
}
