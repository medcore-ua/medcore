<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260103130000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260103130000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260103130000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_room_id_to_appointments_table', $migration->getDescription());

        $schema = new Schema();
        $ref_rooms = $schema->createTable('rooms');
        $ref_rooms->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_rooms->setPrimaryKey(['id']);
        $target = $schema->createTable('appointments');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('appointments'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('appointments')->hasColumn('room_id'));
    }
}
