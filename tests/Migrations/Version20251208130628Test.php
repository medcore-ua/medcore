<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251208130628;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251208130628Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251208130628(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_news_articles_table', $migration->getDescription());

        $schema = new Schema();
        $ref_users = $schema->createTable('users');
        $ref_users->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_users->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('news_articles'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('news_articles'));
    }
}
