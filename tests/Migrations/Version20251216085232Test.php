<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251216085232;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251216085232Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251216085232(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_schedule_exceptions_table', $migration->getDescription());

        $schema = new Schema();
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('schedule_exceptions'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('schedule_exceptions'));
    }
}
