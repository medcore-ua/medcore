<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251216085201;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251216085201Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251216085201(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('add_duration_to_services_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('services');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('duration_minutes', 'string', ['notnull' => false]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('services'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('services')->hasColumn('duration_minutes'));
    }
}
