<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260809081302;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260809081302Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260809081302(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
    }
}
