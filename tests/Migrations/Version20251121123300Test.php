<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123300;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123300Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123300(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_kpi_results_table', $migration->getDescription());

        $schema = new Schema();
        $ref_kpi_definitions = $schema->createTable('kpi_definitions');
        $ref_kpi_definitions->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_kpi_definitions->setPrimaryKey(['id']);
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('kpi_results'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('kpi_results'));
    }
}
