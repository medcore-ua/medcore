<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251127091500;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251127091500Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251127091500(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_kpi_period', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('kpi_definitions');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('kpi_definitions'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('kpi_definitions')->hasColumn('period'));
    }
}
