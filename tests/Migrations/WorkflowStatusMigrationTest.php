<?php

namespace App\Tests\Migrations;

use Doctrine\DBAL\DriverManager;
use DoctrineMigrations\Version20261210140000;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class WorkflowStatusMigrationTest extends TestCase
{
    public function testExistingStatesAndNewDefaults() : void
    {
        $db = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
        $db->executeStatement("CREATE TABLE patients (id INTEGER PRIMARY KEY, status VARCHAR(50) DEFAULT 'active')");
        $db->executeStatement("CREATE TABLE appointments (id INTEGER PRIMARY KEY, status VARCHAR(50) DEFAULT 'scheduled')");
        $db->executeStatement("INSERT INTO patients (status) VALUES ('pending'), ('active')");
        $db->executeStatement("INSERT INTO appointments (status) VALUES ('scheduled'), ('no-show'), ('completed')");

        $migration = new Version20261210140000($db, new NullLogger());
        $migration->up($db->createSchemaManager()->introspectSchema());
        foreach ($migration->getSql() as $query) {
            $db->executeStatement($query->getStatement());
        }

        $db->executeStatement('INSERT INTO patients DEFAULT VALUES');
        $db->executeStatement('INSERT INTO appointments DEFAULT VALUES');
        self::assertSame(['pending', 'active', 'new'], $db->fetchFirstColumn('SELECT status FROM patients ORDER BY id'));
        self::assertSame(
            ['created', 'no-show', 'completed', 'created'],
            $db->fetchFirstColumn('SELECT status FROM appointments ORDER BY id')
        );
    }
}
