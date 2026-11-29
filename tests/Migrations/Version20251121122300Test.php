<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122300;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122300Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122300(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_stock_thresholds_to_inventory_items_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('inventory_items');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('inventory_items'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('inventory_items')->hasColumn('max_stock_level'));
        $this->assertFalse($schema->getTable('inventory_items')->hasColumn('min_stock_level'));
    }
}
