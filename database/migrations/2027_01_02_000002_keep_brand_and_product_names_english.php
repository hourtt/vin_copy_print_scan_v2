<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Product and Brand expose these English labels to storefront cards, pills, and API resources.
    private const TABLES = ['brands', 'products'];

    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        $english = match ($driver) {
            'pgsql' => "name->>'en'",
            'sqlite' => "json_extract(name, '$.en')",
            'mysql', 'mariadb' => "JSON_UNQUOTE(JSON_EXTRACT(name, '$.en'))",
            default => throw new RuntimeException("Unsupported catalog migration driver: {$driver}."),
        };

        foreach (self::TABLES as $table) {
            if (DB::table($table)->whereRaw("NULLIF(TRIM({$english}), '') IS NULL")->exists()) {
                throw new RuntimeException("Add missing English names to {$table} before running this migration.");
            }
        }

        foreach (self::TABLES as $table) {
            if ($driver === 'pgsql') {
                DB::statement("ALTER TABLE {$table} ALTER COLUMN name TYPE text USING ({$english})");
            } else {
                if (in_array($driver, ['mysql', 'mariadb'], true)) {
                    DB::statement("ALTER TABLE {$table} MODIFY COLUMN name LONGTEXT NOT NULL");
                }

                DB::table($table)->update(['name' => DB::raw($english)]);
            }
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        foreach (self::TABLES as $table) {
            if ($driver === 'pgsql') {
                DB::statement("ALTER TABLE {$table} ALTER COLUMN name TYPE jsonb USING jsonb_build_object('en', name)");
            } else {
                DB::table($table)->update(['name' => DB::raw("json_object('en', name)")]);

                if (in_array($driver, ['mysql', 'mariadb'], true)) {
                    DB::statement("ALTER TABLE {$table} MODIFY COLUMN name JSON NOT NULL");
                }
            }
        }
    }
};
