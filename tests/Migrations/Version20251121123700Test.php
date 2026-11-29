<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123700;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123700Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123700(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_backup_policies_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('backup_policies'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('backup_policies'));
    }
}
