<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_prescription_items_table', $migration->getDescription());

        $schema = new Schema();
        $ref_prescriptions = $schema->createTable('prescriptions');
        $ref_prescriptions->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_prescriptions->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('prescription_items'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('prescription_items'));
    }
}
