<?php

namespace App\Services\Catalog;

use App\Enums\CatalogContinuationFailure;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CatalogPaginationService
{
    public function __construct(
        private readonly CatalogService $catalog,
        private readonly CatalogSnapshotStore $snapshots,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array{
     *     products: LengthAwarePaginator|null,
     *     isFiltered: bool,
     *     categorySections: Collection<int, array{products: Collection<int, Product>, hasMore: bool}>,
     *     snapshot: string|null,
     *     perPage: int,
     *     nextPosition: int|null,
     *     categoryNextPositions: array<int, int>
     * }
     */
    public function initialPage(array $filters, int $page, ?int $requestedSize): array
    {
        $isFiltered = $this->catalog->hasActiveFilters($filters);
        $perPage = $this->batchSize($isFiltered, $requestedSize);
        $sections = $this->catalog->catalogSections($filters);
        $products = null;
        $categorySections = collect();
        $nextPosition = null;
        $categoryNextPositions = [];

        if ($isFiltered) {
            foreach ($sections as $categoryId => $entries) {
                $batch = $this->catalog->catalogBatch($filters, $entries, 0, $perPage);
                $next = $batch['nextPosition'];
                $categorySections->put($categoryId, ['products' => $batch['products'], 'hasMore' => $next !== null]);

                if ($next !== null) {
                    $categoryNextPositions[$categoryId] = $next;
                }
            }
        } else {
            $entries = $sections[0];
            $total = count($entries);
            $position = min($page - 1, (int) ceil($total / $perPage)) * $perPage;
            $batch = $this->catalog->catalogBatch($filters, $entries, $position, $perPage);
            $products = new LengthAwarePaginator($batch['products'], $total, $perPage, $page);
            $nextPosition = $batch['nextPosition'];
        }

        $snapshot = $nextPosition !== null || $categoryNextPositions !== []
            ? $this->snapshots->create($filters, $perPage, $sections)
            : null;

        return compact('products', 'isFiltered', 'categorySections', 'snapshot', 'perPage', 'nextPosition', 'categoryNextPositions');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{products: Collection<int, Product>, nextPosition: int|null, perPage: int}|CatalogContinuationFailure
     */
    public function continueFrom(array $filters, ?string $snapshotId, ?int $position, ?int $requestedSize, ?int $categoryId): array|CatalogContinuationFailure
    {
        if ($categoryId === null && $this->catalog->hasActiveFilters($filters)) {
            return CatalogContinuationFailure::InvalidScope;
        }

        if ($snapshotId === null || $position === null || ($snapshot = $this->snapshots->find($snapshotId)) === null) {
            return CatalogContinuationFailure::UnavailableSnapshot;
        }

        if (($snapshot['locale'] ?? null) !== app()->getLocale()) {
            return CatalogContinuationFailure::UnavailableSnapshot;
        }

        $perPage = $this->batchSize($categoryId !== null, $requestedSize);
        $entries = $snapshot['sections'][$categoryId ?? 0] ?? [];
        if ($snapshot['filters'] !== $filters || $snapshot['perPage'] !== $perPage || $position >= count($entries)) {
            return CatalogContinuationFailure::InvalidScope;
        }

        return $this->catalog->catalogBatch($filters, $entries, $position, $perPage) + ['perPage' => $perPage];
    }

    private function batchSize(bool $isFiltered, ?int $requestedSize): int
    {
        if (! $isFiltered) {
            return max(1, (int) config('catalog.paging.global_per_page', 50));
        }

        return min(
            (int) config('catalog.paging.max_per_page', 48),
            max(1, $requestedSize ?? (int) config('catalog.paging.per_page', 24))
        );
    }
}
