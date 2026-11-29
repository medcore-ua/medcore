<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122200;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122200Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122200(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_lab_order_resources_table', $migration->getDescription());

        $schema = new Schema();
        $ref_lab_orders = $schema->createTable('lab_orders');
        $ref_lab_orders->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_lab_orders->setPrimaryKey(['id']);
        $ref_lab_resources = $schema->createTable('lab_resources');
        $ref_lab_resources->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_lab_resources->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('lab_order_resources'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('lab_order_resources'));
    }
}
