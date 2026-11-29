<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121122900;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121122900Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121122900(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_bundle_services_table', $migration->getDescription());

        $schema = new Schema();
        $ref_service_bundles = $schema->createTable('service_bundles');
        $ref_service_bundles->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_service_bundles->setPrimaryKey(['id']);
        $ref_services = $schema->createTable('services');
        $ref_services->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_services->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('bundle_services'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('bundle_services'));
    }
}
