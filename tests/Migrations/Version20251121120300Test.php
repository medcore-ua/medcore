<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121120300;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121120300Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121120300(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_appointments_table', $migration->getDescription());

        $schema = new Schema();
        $ref_patients = $schema->createTable('patients');
        $ref_patients->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_patients->setPrimaryKey(['id']);
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('appointments'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('appointments'));
    }
}
