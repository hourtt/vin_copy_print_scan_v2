<?php

namespace App\Filament\Widgets;

use App\Filament\Support\CatalogLabels;
use App\Filament\Resources\Inquiries\Schemas\InquiryInfolist;
use App\Models\Inquiry;
use App\Support\LocalizedColumn;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentInquiriesWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('admin.recent_inquiries'))
            ->query(
                fn (): Builder => Inquiry::query()->with(['user', 'product.category'])->latest()
            )
            ->columns([
                TextColumn::make('customer')
                    ->label(__('admin.customer'))
                    ->getStateUsing(fn (Inquiry $record): string => $record->user ? trim("{$record->user->first_name} {$record->user->last_name}") : ($record->user_name_snapshot ?? __('admin.guest'))
                    )
                    ->description(fn (Inquiry $record): ?string => $record->user_email_snapshot ?? $record->user?->email)
                    ->searchable(['user_name_snapshot', 'user_email_snapshot']),

                TextColumn::make('product.name')
                    ->label(__('admin.product'))
                    ->default(fn (Inquiry $record) => $record->product_name_snapshot ?? '—')
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query
                        ->whereHas('product', fn (Builder $product): Builder => CatalogLabels::search($product, $search))
                        ->orWhereRaw("LOWER(product_name_snapshot) LIKE LOWER(?) ESCAPE '!'", ['%'.LocalizedColumn::escapeSearch($search).'%'])),

                TextColumn::make('product.category.name')
                    ->label(__('admin.category'))
                    ->badge()
                    ->color('gray')
                    ->default('—'),

                TextColumn::make('product_price_snapshot')
                    ->label(__('admin.price'))
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('admin.date'))
                    ->dateTime('M d, Y - h:i A', 'Asia/Phnom_Penh')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('view')
                    ->label(__('admin.view'))
                    ->icon('heroicon-m-eye')
                    ->button()
                    ->color('primary')
                    ->modalHeading(fn (Inquiry $record): string => '#INQ-'.str_pad($record->id, 5, '0', STR_PAD_LEFT))
                    ->modalWidth('3xl')
                    ->schema(fn (Schema $schema): Schema => InquiryInfolist::configure($schema))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(__('admin.close')),
            ])
            ->recordAction(null)
            ->recordUrl(null)
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
