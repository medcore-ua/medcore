<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251126152844;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251126152844Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251126152844(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_notes_to_lab_orders_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('lab_orders');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('lab_orders'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('lab_orders')->hasColumn('notes'));
    }
}
