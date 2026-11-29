<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260106115000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260106115000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260106115000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_settings_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('settings'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('settings'));
    }
}
