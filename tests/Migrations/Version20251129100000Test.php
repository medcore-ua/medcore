<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251129100000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251129100000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251129100000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_insurance_companies_table', $migration->getDescription());

        $schema = new Schema();

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('insurance_companies'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('insurance_companies'));
    }
}
