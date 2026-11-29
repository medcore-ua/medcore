<?php

namespace App\Tests\Migrations;

use DoctrineMigrations\Version20260107101500;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class Version20260107101500Test extends TestCase
{
    public function testUpDropsDepartmentColumnAndDownRestoresIt() : void
    {
        $migration = new Version20260107101500(
            $this->createMock(Connection::class),
            new NullLogger()
        );

        $this->assertSame('remove_department_text_from_employees_table', $migration->getDescription());

        $schema = new Schema();
        $target = $schema->createTable('employees');
        $target->addColumn('id', 'integer', ['unsigned' => true]);
        $target->addColumn('department', 'string', ['length' => 100, 'notnull' => false]);

        $migration->up($schema);
        $this->assertFalse($target->hasColumn('department'));

        // Calling up() again when department is already absent is a safe no-op
        $migration->up($schema);
        $this->assertFalse($target->hasColumn('department'));

        $migration->down($schema);
        $this->assertTrue($target->hasColumn('department'));
    }
}
