<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251124100000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251124100000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251124100000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_intervention_codes_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('intervention_codes'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('intervention_codes'));
    }
}
