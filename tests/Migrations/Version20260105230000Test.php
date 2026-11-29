<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260105230000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260105230000Test extends TestCase
{
    public function testUpAndDown() : void
    {
        $migration = new Version20260105230000(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('update_employees_add_department_id', $migration->getDescription());

        $schema = new Schema();
        $ref_departments = $schema->createTable('departments');
        $ref_departments->addColumn('id', 'integer', ['unsigned' => true]);
        $ref_departments->setPrimaryKey(['id']);
        $target = $schema->createTable('employees');
        $target->addColumn('id', 'integer', ['unsigned' => true]);

        $migration->up($schema);
        $this->assertTrue($schema->hasTable('employees'));

        $migration->down($schema);
        $this->assertFalse($schema->getTable('employees')->hasColumn('department_id'));
    }
}
