<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251125180150;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251125180150Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251125180150(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_user_oauth_identities_table', $migration->getDescription());

        $schema = new Schema();
        $ref = $schema->createTable('users');
        $ref->addColumn('id', 'integer', ['unsigned' => true]);
        $ref->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('user_oauth_identities'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('user_oauth_identities'));
    }
}
