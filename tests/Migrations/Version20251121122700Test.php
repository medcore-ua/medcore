<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122700;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122700Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122700(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_services_table', $migration->getDescription());

        $schema = new Schema();
        $ref_service_categories = $schema->createTable('service_categories');
        $ref_service_categories->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_service_categories->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('services'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('services'));
    }
}
