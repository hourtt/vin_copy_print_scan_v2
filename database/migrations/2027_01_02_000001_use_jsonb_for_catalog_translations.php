<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->convert('jsonb');
    }

    public function down(): void
    {
        $this->convert('json');
    }

    private function convert(string $type): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        foreach (['brands' => ['name'], 'products' => ['name', 'description'], 'categories' => ['name', 'description']] as $table => $columns) {
            $changes = array_map(fn (string $column): string => "ALTER COLUMN {$column} TYPE {$type} USING {$column}::{$type}", $columns);

            DB::statement("ALTER TABLE {$table} ".implode(', ', $changes));
        }
    }
};
