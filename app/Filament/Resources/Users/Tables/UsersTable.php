<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label(__('admin.first_name'))
                    ->searchable()
                    ->placeholder(__('admin.not_available'))
                    ->alignCenter(),
                TextColumn::make('last_name')
                    ->label(__('admin.last_name'))
                    ->searchable()
                    ->placeholder(__('admin.not_available'))
                    ->alignCenter(),
                TextColumn::make('email')
                    ->label(__('admin.email_address'))
                    ->searchable()
                    ->placeholder(__('admin.not_available'))
                    ->alignCenter(),
                TextColumn::make('phone_number')
                    ->label(__('admin.phone_number'))
                    ->searchable()
                    ->placeholder(__('admin.not_available'))
                    ->alignCenter(),
                ImageColumn::make('profile_image')
                    ->label(__('admin.avatar'))
                    ->circular()
                    ->alignCenter()
                    ->getStateUsing(fn(User $record): string => $record->profile_image_url),
                IconColumn::make('is_banned')
                    ->label(__('admin.banned'))
                    ->boolean()
                    ->trueIcon('heroicon-o-no-symbol')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->alignCenter(),
                TextColumn::make('email_verified_at')
                    ->label(__('admin.verified_at'))
                    ->dateTime('M d, Y - h:i A', 'Asia/Phnom_Penh')
                    ->sortable()
                    ->placeholder(__('admin.unverified'))
                    ->alignCenter(),
                TextColumn::make('created_at')
                    ->label(__('admin.registered'))
                    ->dateTime('M d, Y - h:i A', 'Asia/Phnom_Penh')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(fn (User $record): string => __('admin.customer_profile_heading', ['name' => trim("{$record->first_name} {$record->last_name}")]))
                    ->modalWidth('3xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel(__('admin.close')),
                Action::make('toggleBan')
                    ->label(fn (User $record): string => $record->is_banned ? __('admin.unban_customer') : __('admin.ban_customer'))
                    ->icon(fn (User $record): string => $record->is_banned ? 'heroicon-o-check-circle' : 'heroicon-o-no-symbol')
                    ->color(fn (User $record): string => $record->is_banned ? 'success' : 'danger')
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => $record->is_banned ? __('admin.unban_customer') : __('admin.ban_customer'))
                    ->modalDescription(fn (User $record): string => $record->is_banned
                        ? __('admin.unban_confirmation', ['name' => trim("{$record->first_name} {$record->last_name}")])
                        : __('admin.ban_confirmation', ['name' => trim("{$record->first_name} {$record->last_name}")]))
                    ->action(function (User $record): void {
                        // is_banned is not mass-assignable by design.
                        $record->forceFill(['is_banned' => ! $record->is_banned])->save();
                    }),
            ])
            ->recordAction(null)
            ->recordUrl(null);
    }
}
