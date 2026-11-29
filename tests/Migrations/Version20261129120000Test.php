<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20261129120000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20261129120000Test extends TestCase
{
    public function testUpAndDownManageMessengerMessagesTable() : void
    {
        $migration = new Version20261129120000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame(
            'Create messenger_messages table for the Doctrine message queue transport',
            $migration->getDescription()
        );

        $schema = new Schema();
        $migration->up($schema);

        $this->assertTrue($schema->hasTable('messenger_messages'));
        $table = $schema->getTable('messenger_messages');
        $this->assertTrue($table->hasColumn('id'));
        $this->assertTrue($table->hasColumn('body'));
        $this->assertTrue($table->hasColumn('headers'));
        $this->assertTrue($table->hasColumn('queue_name'));
        $this->assertTrue($table->hasColumn('created_at'));
        $this->assertTrue($table->hasColumn('available_at'));
        $this->assertTrue($table->hasColumn('delivered_at'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('messenger_messages'));
    }
}
