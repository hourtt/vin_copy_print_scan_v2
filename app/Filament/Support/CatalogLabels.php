<?php

namespace App\Filament\Support;

use App\Support\LocalizedColumn;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class CatalogLabels
{
    public static function nameColumn(?string $relation = null): TextColumn
    {
        return TextColumn::make($relation ? "{$relation}.name" : 'name')
            ->getStateUsing(fn (Model $record, HasTable $livewire): ?string => ($relation ? $record->{$relation} : $record)
                ?->getTranslation('name', static::locale($livewire)))
            ->searchable(query: fn (Builder $query, string $search, HasTable $livewire): Builder => $relation
                ? $query->whereHas($relation, fn (Builder $related): Builder => static::search($related, $search, static::locale($livewire)))
                : static::search($query, $search, static::locale($livewire)))
            ->sortable(query: function (Builder $query, string $direction, HasTable $livewire) use ($relation): Builder {
                if (! $relation) {
                    return $query->orderBy(LocalizedColumn::expression($query, $query->qualifyColumn('name'), static::locale($livewire)), $direction);
                }

                $belongsTo = $query->getModel()->{$relation}();
                $related = $belongsTo->getRelated()->newQuery();
                $name = LocalizedColumn::expression($related, $related->qualifyColumn('name'), static::locale($livewire));

                return $query->orderBy($related->select($name)
                    ->whereColumn($belongsTo->getQualifiedOwnerKeyName(), $belongsTo->getQualifiedForeignKeyName())
                    ->limit(1), $direction);
            });
    }

    public static function relationship(Select $select, string $relation): Select
    {
        return $select
            ->relationship($relation, 'name')
            ->getOptionLabelFromRecordUsing(fn (Model $record): string => $record->getTranslation('name', app()->getLocale()))
            ->getSearchResultsUsing(function (Select $component, string $search): array {
                $query = $component->getRelationship()->getRelated()->newQuery();

                return static::search($query, $search)
                    ->orderBy(LocalizedColumn::expression($query, $query->qualifyColumn('name')))
                    ->limit($component->getOptionsLimit())
                    ->get()
                    ->mapWithKeys(fn (Model $record): array => [$record->getKey() => $component->getOptionLabelFromRecord($record)])
                    ->all();
            })
            ->searchable();
    }

    /** @param class-string<Model> $model */
    public static function options(string $model, ?HasTable $livewire = null): array
    {
        $locale = $livewire ? static::locale($livewire) : app()->getLocale();
        $query = $model::query();

        return $query->orderBy(LocalizedColumn::expression($query, $query->qualifyColumn('name'), $locale))
            ->get()
            ->mapWithKeys(fn (Model $record): array => [$record->getKey() => $record->getTranslation('name', $locale)])
            ->all();
    }

    public static function search(Builder $query, string $search, ?string $locale = null): Builder
    {
        return LocalizedColumn::search($query, $query->qualifyColumn('name'), '%'.LocalizedColumn::escapeSearch($search).'%', locale: $locale);
    }

    private static function locale(HasTable $livewire): string
    {
        $locale = $livewire->getActiveTableLocale();

        return array_key_exists($locale ?? '', config('app.locales', [])) ? $locale : app()->getLocale();
    }
}
