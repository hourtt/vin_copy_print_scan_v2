<?php

namespace App\Filament\Resources\Inquiries\Tables;

use App\Models\Inquiry;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_name_snapshot')
                    ->label(__('admin.customer'))
                    ->searchable(),
                TextColumn::make('user_email_snapshot')
                    ->label(__('admin.email'))
                    ->searchable(),
                TextColumn::make('user_phone_snapshot')
                    ->label(__('admin.phone'))
                    ->searchable(),
                TextColumn::make('product_name_snapshot')
                    ->label(__('admin.product'))
                    ->searchable(),
                TextColumn::make('product_price_snapshot')
                    ->label(__('admin.price_usd'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('language')
                    ->label(__('admin.language'))
                    ->formatStateUsing(fn (string $state): string => match (strtolower($state)) {
                        'en' => __('admin.languages.en'),
                        'km' => __('admin.languages.km'),
                        'zh', 'zh_cn' => __('admin.languages.zh_CN'),
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(__('admin.submitted_at'))
                    ->dateTime('M d, Y - h:i A', 'Asia/Phnom_Penh')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(fn (Inquiry $record): string => '#INQ-'.str_pad($record->id, 5, '0', STR_PAD_LEFT))
                    ->modalWidth('3xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(__('admin.close')),
            ])
            ->recordAction(null)
            ->recordUrl(null);
    }
}
