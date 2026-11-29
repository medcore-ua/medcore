<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121121800;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121121800Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121121800(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_attachment_acl_table', $migration->getDescription());

        $schema = new Schema();
        $ref_attachments = $schema->createTable('attachments');
        $ref_attachments->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_attachments->setPrimaryKey(['id']);
        $ref_roles = $schema->createTable('roles');
        $ref_roles->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_roles->setPrimaryKey(['id']);
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('attachment_acl'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('attachment_acl'));
    }
}
