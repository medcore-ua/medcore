<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260106183539;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260106183539Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260106183539(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_hotp_support_to_users_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('users');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('mfa_counter', 'string', ['notnull' => false]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('users'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_counter'));
    }
}
