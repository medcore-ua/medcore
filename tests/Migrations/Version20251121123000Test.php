<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_payments_table', $migration->getDescription());

        $schema = new Schema();
        $ref_invoices = $schema->createTable('invoices');
        $ref_invoices->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_invoices->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('payments'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('payments'));
    }
}
