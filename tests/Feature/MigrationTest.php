<?php

namespace Tests\Feature;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class MigrationTest extends TestCase
{
    public function test_database_refuses_a_duplicate_email(): void
    {
        $this->createUser();

        $this->expectException(UniqueConstraintViolationException::class);
        DB::table('user')->insert(['name' => 'B', 'surname' => 'B', 'username' => 'b', 'email' => 'anna@example.test', 'password' => 'x']);
    }

    public function test_migration_stops_and_names_existing_duplicates(): void
    {
        $migration = require database_path('migrations/2026_12_23_000001_make_user_email_unique.php');
        $migration->down();
        $this->createUser();
        DB::table('user')->insert(['name' => 'B', 'surname' => 'B', 'username' => 'b', 'email' => 'anna@example.test', 'password' => 'x']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('anna@example.test');
        $migration->up();
    }
}
