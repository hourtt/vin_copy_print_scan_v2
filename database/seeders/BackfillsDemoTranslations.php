<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;

trait BackfillsDemoTranslations
{
    /** @param array<string, array<string, string>> $defaults */
    private function backfillTranslations(Category|Product $record, array $defaults): void
    {
        $record->getConnection()->transaction(function () use ($record, $defaults): void {
            $query = $record->newQuery()->whereKey($record->getKey());
            $current = (clone $query)->lockForUpdate()->first();

            if ($current === null) {
                return;
            }

            $updates = [];

            foreach ($defaults as $column => $translations) {
                // Read stored keys directly: the translation accessor filters out null and empty values.
                $raw = $current->getRawOriginal($column);
                $existing = $raw === null ? [] : json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
                $missing = array_diff_key($translations, $existing);

                if ($missing !== []) {
                    $updates[$column] = json_encode($existing + $missing, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                }
            }

            if ($updates !== []) {
                // Bypass model hooks and timestamps so only the translated columns are changed.
                $query->toBase()->update($updates);
            }
        });
    }
}
