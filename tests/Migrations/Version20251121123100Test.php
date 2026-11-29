<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123100;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123100Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123100(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_contracts_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('contracts'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('contracts'));
    }
}
