<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20251121123500;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20251121123500Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20251121123500(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('create_dictionary_values_table', $migration->getDescription());

        $schema = new Schema();
        $ref_dictionaries = $schema->createTable('dictionaries');
        $ref_dictionaries->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_dictionaries->setPrimaryKey(['id']);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('dictionary_values'));

        $migration->down($schema);
        $this->assertFalse($schema->hasTable('dictionary_values'));
    }
}
