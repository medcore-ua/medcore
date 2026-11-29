<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121120500;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121120500Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121120500(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_default_status_to_appointments', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('appointments');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('status', 'string', ['length' => 50]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('appointments'));

        $migration->down($schema);
        $this->assertIsString($migration->getDescription());
    }
}
