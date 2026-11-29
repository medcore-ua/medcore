<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122500;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122500Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122500(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_type_to_invoices_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
        $this->assertIsString($migration->getDescription());
    }
}
