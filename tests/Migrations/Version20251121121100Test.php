<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121121100;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121121100Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121121100(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_fulltext_index_to_patients_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
        $this->assertIsString($migration->getDescription());
    }
}
