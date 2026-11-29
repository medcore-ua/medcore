<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260103120000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260103120000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260103120000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_rooms_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('rooms'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('rooms'));
    }
}
