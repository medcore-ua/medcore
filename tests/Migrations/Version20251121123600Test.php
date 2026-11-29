<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123600;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123600Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123600(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_auth_configs_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('auth_configs'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('auth_configs'));
    }
}
