<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260105120000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260105120000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260105120000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_mfa_settings_to_users_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('users');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('mfa_backup_codes', 'string', ['notnull' => false]);
        $target->addColumn('mfa_enabled', 'string', ['notnull' => false]);
        $target->addColumn('mfa_pending', 'string', ['notnull' => false]);
        $target->addColumn('mfa_secret', 'string', ['notnull' => false]);
        $target->addColumn('mfa_type', 'string', ['notnull' => false]);
        $target->addColumn('mfa_verified_at', 'string', ['notnull' => false]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('users'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_backup_codes'));
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_enabled'));
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_pending'));
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_secret'));
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_type'));
        $this->assertFalse($schema->getTable('users')->hasColumn('mfa_verified_at'));
    }
}
