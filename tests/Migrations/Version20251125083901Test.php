<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251125083901;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251125083901Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251125083901(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_provider_to_users_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('users');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('users'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('users')->hasColumn('provider'));
        $this->assertFalse($schema->getTable('users')->hasColumn('provider_id'));
    }
}
