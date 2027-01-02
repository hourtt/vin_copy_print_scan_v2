<?php

namespace App\Services\Catalog;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSnapshotStore
{
    /**
     * @param  array<string, mixed>  $filters
     * @param  array<int, list<array{int, int}>>  $sections  Ordered pairs of product ID and original category ID.
     */
    public function create(array $filters, int $perPage, array $sections): string
    {
        $now = now();
        $id = (string) Str::uuid();

        // Bound cleanup work even when many visitors abandon an old snapshot.
        $expired = DB::table('catalog_snapshots')->where('expires_at', '<=', $now)
            ->orderBy('expires_at')->limit(100)->pluck('id');
        if ($expired->isNotEmpty()) {
            DB::table('catalog_snapshots')->whereIn('id', $expired)->delete();
        }

        $locale = app()->getLocale();

        DB::table('catalog_snapshots')->insert([
            'id' => $id,
            'payload' => json_encode(compact('filters', 'perPage', 'sections', 'locale'), JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION),
            'expires_at' => $now->addSeconds((int) config('catalog.paging.snapshot_ttl', 1800)),
        ]);

        return $id;
    }

    /** @return array{filters: array<string, mixed>, perPage: int, sections: array<int, list<array{int, int}>>}|null */
    public function find(string $id): ?array
    {
        $payload = DB::table('catalog_snapshots')->where('id', $id)
            ->where('expires_at', '>', now())->value('payload');

        return $payload === null ? null : json_decode($payload, true, flags: JSON_THROW_ON_ERROR);
    }
}
