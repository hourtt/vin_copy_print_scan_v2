<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'brands' => ['name'],
        'categories' => ['name', 'description'],
        'products' => ['name', 'description'],
    ];

    public function up(): void
    {
        $this->convert(true);
    }

    public function down(): void
    {
        $this->convert(false);
    }

    private function convert(bool $toJson): void
    {
        $driver = DB::connection()->getDriverName();
        $work = function () use ($driver, $toJson): void {
            if (! $toJson) {
                $this->assertRollbackIsSafe($driver);
            }

            foreach (self::COLUMNS as $table => $columns) {
                match ($driver) {
                    'sqlite' => $this->convertSqlite($table, $columns, $toJson),
                    'pgsql' => $this->convertPostgres($table, $columns, $toJson),
                    'mysql', 'mariadb' => $this->convertMysql($table, $columns, $toJson),
                    default => throw new RuntimeException("Unsupported catalog migration driver: {$driver}."),
                };
            }
        };

        if ($driver === 'sqlite') {
            // Laravel rebuilds the tables on change(). Disable FK enforcement before
            // starting the transaction so dropping the old table cannot cascade.
            Schema::withoutForeignKeyConstraints(fn () => DB::transaction($work));
        } else {
            $work();
        }
    }

    private function convertSqlite(string $table, array $columns, bool $toJson): void
    {
        if (! $toJson) {
            $this->rewriteColumns($table, $columns, fn (string $col) => "json_extract({$col}, '$.en')");
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $toJson): void {
            foreach ($columns as $column) {
                $definition = $toJson ? $blueprint->json($column) : ($column === 'name' ? $blueprint->string($column) : $blueprint->text($column));
                $definition->nullable($column !== 'name')->change();
            }
        });

        if ($toJson) {
            $this->rewriteColumns($table, $columns, fn (string $col) => "CASE WHEN {$col} IS NOT NULL THEN json_object('en', {$col}) END");
        }
    }

    private function convertPostgres(string $table, array $columns, bool $toJson): void
    {
        Schema::table($table, function (Blueprint $blueprint) use ($columns, $toJson): void {
            foreach ($columns as $column) {
                $using = $toJson
                    ? "CASE WHEN {$column} IS NOT NULL THEN json_build_object('en', {$column}) END"
                    : "{$column}->>'en'";
                $definition = $toJson ? $blueprint->jsonb($column) : ($column === 'name' ? $blueprint->string($column) : $blueprint->text($column));
                $definition->nullable($column !== 'name')->using($using)->change();
            }
        });
    }

    private function convertMysql(string $table, array $columns, bool $toJson): void
    {
        // MySQL DDL implicitly commits. Keep the originals until staged values
        // are populated, then replace them in a single ALTER for this table.
        if ($this->mysqlNameIsJson($table) === $toJson) {
            return;
        }

        foreach ($columns as $column) {
            $stage = "{$column}_catalog_conversion";
            if (! Schema::hasColumn($table, $stage)) {
                Schema::table($table, function (Blueprint $blueprint) use ($stage, $column, $toJson): void {
                    $definition = $toJson ? $blueprint->json($stage) : ($column === 'name' ? $blueprint->string($stage) : $blueprint->text($stage));
                    $definition->nullable();
                });
            }
        }

        $this->rewriteColumns($table, $columns, fn (string $col) => $toJson
            ? "CASE WHEN {$col} IS NOT NULL THEN JSON_OBJECT('en', {$col}) END"
            : "CASE WHEN JSON_TYPE(JSON_EXTRACT({$col}, '$.en')) = 'STRING' THEN JSON_UNQUOTE(JSON_EXTRACT({$col}, '$.en')) END", '_catalog_conversion');

        $changes = [];
        $grammar = DB::connection()->getQueryGrammar();
        foreach ($columns as $column) {
            $original = $grammar->wrap($column);
            $stage = $grammar->wrap("{$column}_catalog_conversion");
            $type = $toJson ? 'JSON' : ($column === 'name' ? 'VARCHAR(255)' : 'TEXT');
            $nullability = $column === 'name' ? 'NOT NULL' : 'NULL';
            $changes[] = "DROP COLUMN {$original}";
            $changes[] = "CHANGE COLUMN {$stage} {$original} {$type} {$nullability}";
        }

        $wrapped = $grammar->wrapTable($table);
        DB::statement("ALTER TABLE {$wrapped} ".implode(', ', $changes));
    }

    private function mysqlNameIsJson(string $table): bool
    {
        // MariaDB implements JSON as LONGTEXT; the former name was VARCHAR.
        return in_array(Schema::getColumnType($table, 'name'), ['json', 'longtext'], true);
    }

    private function rewriteColumns(string $table, array $columns, Closure $expression, string $suffix = ''): void
    {
        $grammar = DB::connection()->getQueryGrammar();
        $values = [];
        foreach ($columns as $column) {
            $values[$column.$suffix] = DB::raw($expression($grammar->wrap($column)));
        }

        DB::table($table)->update($values);
    }

    private function assertRollbackIsSafe(string $driver): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            if (in_array($driver, ['mysql', 'mariadb'], true) && ! $this->mysqlNameIsJson($table)) {
                continue;
            }

            foreach (DB::table($table)->select('id', ...$columns)->lazyById() as $row) {
                foreach ($columns as $column) {
                    $raw = $row->{$column};
                    if ($raw === null && $column !== 'name') {
                        continue;
                    }

                    $translations = json_decode((string) $raw, true, flags: JSON_THROW_ON_ERROR);
                    $english = is_array($translations) ? ($translations['en'] ?? null) : null;
                    $emptyDescription = $column === 'description' && ($translations === [] || $translations === ['en' => null]);
                    if (! $emptyDescription && (
                        ! is_array($translations) || array_keys($translations) !== ['en'] || ! is_string($english)
                        || ($column === 'name' && mb_strlen($english) > 255)
                        || ($column === 'description' && in_array($driver, ['mysql', 'mariadb'], true) && strlen($english) > 65535)
                    )) {
                        throw new RuntimeException("Cannot roll back catalog translations without data loss: {$table}.{$column}, ID {$row->id}.");
                    }
                }
            }
        }
    }
};
