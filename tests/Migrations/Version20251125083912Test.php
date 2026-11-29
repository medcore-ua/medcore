<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251125083912;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251125083912Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251125083912(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('make_password_nullable_in_users_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertNotEmpty($migration->getSql());

        $migration->down($schema);
    }
}
