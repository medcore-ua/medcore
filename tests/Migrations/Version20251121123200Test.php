<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123200;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123200Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123200(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_kpi_definitions_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('kpi_definitions'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('kpi_definitions'));
    }
}
