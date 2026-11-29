<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251205180216;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251205180216Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251205180216(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_profile_photo_path_to_users_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('users');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('profile_photo_path', 'string', ['notnull' => false]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('users'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('users')->hasColumn('profile_photo_path'));
    }
}
