<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121120900;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121120900Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121120900(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_status_to_patients_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('patients');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('patients'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('patients')->hasColumn('status'));
    }
}
