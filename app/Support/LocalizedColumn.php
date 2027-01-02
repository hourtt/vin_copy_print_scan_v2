<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Expression;
use InvalidArgumentException;

/** SQL helpers for the displayed translation: requested locale, then English. */
final class LocalizedColumn
{
    public static function expression(Builder $query, string $column, ?string $locale = null): Expression
    {
        if (! preg_match('/\A(?:[A-Za-z_][A-Za-z0-9_]*\.)?[A-Za-z_][A-Za-z0-9_]*\z/', $column)) {
            throw new InvalidArgumentException('Invalid localized column identifier.');
        }

        $base = $query->getQuery();
        $driver = $base->getConnection()->getDriverName();
        $wrapped = $base->getGrammar()->wrap($column);
        $locale ??= app()->getLocale();
        $fallback = (string) config('app.fallback_locale', 'en');

        $extract = static function (string $locale) use ($driver, $wrapped): string {
            // Expression cannot carry bindings; only validated locale identifiers enter the SQL.
            if (! preg_match('/\A[A-Za-z][A-Za-z0-9_-]*\z/', $locale)) {
                throw new InvalidArgumentException('Invalid locale identifier.');
            }

            $path = '$."'.$locale.'"';

            return match ($driver) {
                'sqlite' => "NULLIF(json_extract({$wrapped}, '{$path}'), '')",
                'pgsql' => "NULLIF({$wrapped}->>'{$locale}', '')",
                'mysql', 'mariadb' => "CASE WHEN JSON_TYPE(JSON_EXTRACT({$wrapped}, '{$path}')) = 'STRING' THEN NULLIF(JSON_UNQUOTE(JSON_EXTRACT({$wrapped}, '{$path}')), '') END",
                default => throw new InvalidArgumentException("Unsupported localized column driver: {$driver}."),
            };
        };

        $selected = $extract($locale);

        return new Expression($locale === $fallback ? $selected : 'COALESCE('.$selected.', '.$extract($fallback).')');
    }

    public static function search(Builder $query, string $column, string $pattern, string $boolean = 'and', ?string $locale = null): Builder
    {
        $boolean = strtolower($boolean);
        if (! in_array($boolean, ['and', 'or'], true)) {
            throw new InvalidArgumentException('Boolean must be and or or.');
        }

        $base = $query->getQuery();
        $expression = self::expression($query, $column, $locale)->getValue($base->getGrammar());
        $operator = $base->getConnection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

        return $query->whereRaw("LOWER({$expression}) {$operator} LOWER(?) ESCAPE '!'", [$pattern], $boolean);
    }

    /** Escape literal input before adding intentional LIKE wildcards. */
    public static function escapeSearch(string $value): string
    {
        return strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']);
    }
}
