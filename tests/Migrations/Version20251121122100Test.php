<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122100;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122100Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122100(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_lab_resources_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('lab_resources'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('lab_resources'));
    }
}
