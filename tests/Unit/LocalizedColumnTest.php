<?php

namespace Tests\Unit;

use App\Support\LocalizedColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedColumnTest extends TestCase
{
    public function test_postgres_expression_guards_legacy_text_before_json_extraction(): void
    {
        $query = DB::connection('pgsql')->table('localized_column_test');
        $builder = new Builder($query);
        $expression = LocalizedColumn::expression($builder, 'name', 'km')->getValue($query->getGrammar());

        $this->assertStringContainsString("pg_input_is_valid((\"name\")::text, 'json')", $expression);
        $this->assertStringContainsString("((\"name\")::text)::json->>'km'", $expression);
        $this->assertStringContainsString("ELSE NULLIF((\"name\")::text, '')", $expression);

        $this->assertStringContainsString("pg_input_is_valid((\"name\")::text, 'json')", $expression);
    }

    public function test_postgres_english_locale_uses_legacy_text_without_json_cast(): void
    {
        $query = DB::connection('pgsql')->table('localized_column_test');
        $builder = new Builder($query);
        $expression = LocalizedColumn::expression($builder, 'name', 'en')->getValue($query->getGrammar());

        $this->assertStringContainsString("pg_input_is_valid((\"name\")::text, 'json')", $expression);
        $this->assertStringContainsString("ELSE NULLIF((\"name\")::text, '')", $expression);
        $this->assertStringContainsString("((\"name\")::text)::json->>'en'", $expression);
    }
}
