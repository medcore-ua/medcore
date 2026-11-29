<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122600;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122600Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122600(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_service_categories_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('service_categories'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('service_categories'));
    }
}
