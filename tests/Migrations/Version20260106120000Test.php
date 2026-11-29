<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260106120000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260106120000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260106120000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_mfa_policy_settings', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('settings');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('mfa_force_roles', 'string', ['notnull' => false]);
        $target->addColumn('mfa_policy', 'string', ['notnull' => false]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('settings'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('settings')->hasColumn('mfa_force_roles'));
        $this->assertFalse($schema->getTable('settings')->hasColumn('mfa_policy'));
    }
}
