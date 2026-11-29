<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260107125202;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260107125202Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260107125202(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_hotp_last_counter_to_users_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('users');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('mfa_last_counter', 'string', ['notnull' => false]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('users'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_last_counter'));
    }
}
