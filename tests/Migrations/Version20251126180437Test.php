<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251126180437;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251126180437Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251126180437(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_utilization_and_readmission_kpi_types', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
        $this->assertIsString($migration->getDescription());
    }
}
