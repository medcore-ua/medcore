<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260105210000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260105210000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260105210000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_departments_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('departments'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('departments'));
    }
}
