<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121120100;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121120100Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121120100(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_users_table', $migration->getDescription());

        $schema = new Schema();
        $ref = $schema->createTable('roles');
        $ref->addColumn('id', 'integer', ['unsigned' => true]);
        $ref->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('users'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('users'));
    }
}
