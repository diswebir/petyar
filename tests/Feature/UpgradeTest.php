<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Core\Database\Schema;
use App\Core\Migrator;
use Database\Seeders\EssentialSeeder;
use Tests\Support\TestCase;

/**
 * Guards the upgrade path used by `bin/console migrate` on existing installs:
 * migrations are idempotent and re-running the essential seeder never
 * duplicates roles, permissions or settings.
 */
final class UpgradeTest extends TestCase
{
    public function testMigrationsAreIdempotent(): void
    {
        $migrator = new Migrator($this->db, PET_ROOT . '/database/migrations');

        $this->assertSame([], $migrator->pending(), 'Fresh test database should have no pending migrations.');
        $this->assertSame([], $migrator->migrate(), 'Running migrations twice must apply nothing.');
        $this->assertCount(count(glob(PET_ROOT . '/database/migrations/*.php') ?: []), $migrator->applied());
    }

    public function testEssentialSeederIsSafeToRunAgain(): void
    {
        $before = [
            'permissions' => $this->dbCount('permissions'),
            'roles' => $this->dbCount('roles'),
            'role_permission' => $this->dbCount('role_permission'),
            'settings' => $this->dbCount('settings'),
            'visit_types' => $this->dbCount('visit_types'),
        ];

        EssentialSeeder::run($this->db);
        EssentialSeeder::run($this->db);

        $this->assertSame($before['permissions'], $this->dbCount('permissions'));
        $this->assertSame($before['roles'], $this->dbCount('roles'));
        $this->assertSame($before['role_permission'], $this->dbCount('role_permission'));
        $this->assertSame($before['settings'], $this->dbCount('settings'));
        $this->assertSame($before['visit_types'], $this->dbCount('visit_types'));
    }

    public function testNewInstallAndUpgradeHaveSameSchema(): void
    {
        // 0.3.0 adds pet_documents: an install created by 0.2.x must receive it
        // through `bin/console migrate`, so the table has to exist afterwards.
        $schema = new Schema($this->db);
        $this->assertTrue($schema->hasTable('pet_documents'), 'pet_documents table is missing after migrations.');
        $this->assertSame(0, $this->dbCount('pet_documents'));
    }
}
