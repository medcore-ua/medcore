<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251125200000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251125200000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251125200000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_waitlist_id_to_appointments', $migration->getDescription());

        $schema = new Schema();
        $ref_waitlists = $schema->createTable('waitlists');
        $ref_waitlists->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_waitlists->setPrimaryKey(['id']);
        $target = $schema->createTable('appointments');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('appointments'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('appointments')->hasColumn('waitlist_id'));
    }
}
