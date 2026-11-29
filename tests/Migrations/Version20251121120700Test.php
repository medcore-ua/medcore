<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121120700;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121120700Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121120700(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_inventory_items_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('inventory_items'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('inventory_items'));
    }
}
