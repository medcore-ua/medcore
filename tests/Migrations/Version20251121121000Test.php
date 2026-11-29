<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121121000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121121000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121121000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_audit_logs_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('audit_logs'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('audit_logs'));
    }
}
