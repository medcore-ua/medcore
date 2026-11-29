<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260102210000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260102210000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260102210000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_pending_status_to_patients', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
        $this->assertIsString($migration->getDescription());
    }
}
