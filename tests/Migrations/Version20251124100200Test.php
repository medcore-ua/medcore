<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251124100200;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251124100200Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251124100200(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_ticket_and_contact_to_waitlists_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('waitlists');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('waitlists'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('waitlists')->hasColumn('contact_email'));
        $this->assertFalse($schema->getTable('waitlists')->hasColumn('contact_phone'));
        $this->assertFalse($schema->getTable('waitlists')->hasColumn('ticket_number'));
    }
}
