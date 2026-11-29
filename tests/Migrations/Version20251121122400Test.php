<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122400;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122400Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122400(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_inventory_movements_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
        $this->assertIsString($migration->getDescription());
    }
}
