<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251216085215;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251216085215Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251216085215(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_doctor_schedules_table', $migration->getDescription());

        $schema = new Schema();
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('doctor_schedules'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('doctor_schedules'));
    }
}
