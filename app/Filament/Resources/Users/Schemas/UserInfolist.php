<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Carbon\Carbon;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                // 1. Customer Overview Card with Avatar & Primary Info
                Section::make(__('admin.customer_profile'))
                    ->icon('heroicon-m-user-circle')
                    ->columnSpanFull()
                    ->schema([
                        Group::make([
                            ImageEntry::make('profile_image')
                                ->hiddenLabel()
                                ->circular()
                                ->imageSize(84)
                                ->getStateUsing(fn(User $record): string => $record->profile_image_url)
                                ->extraImgAttributes([
                                    'alt' => __('admin.customer_avatar'),
                                    'class' => 'w-[84px] h-[84px] rounded-full object-cover shrink-0 ring-4 ring-amber-500/20 shadow-sm',
                                ])
                                ->extraAttributes([
                                    'class' => 'shrink-0 self-start',
                                ]),

                            Grid::make([
                                'default' => 1,
                                'sm' => 2,
                            ])
                                ->extraAttributes([
                                    'class' => 'min-w-0 flex-1 w-full',
                                ])
                                ->schema([
                                    TextEntry::make('full_name')
                                        ->label(__('admin.customer_name'))
                                        ->weight('bold')
                                        ->getStateUsing(fn (User $record): string => trim("{$record->first_name} {$record->last_name}") ?: __('admin.not_available'))
                                        ->columnSpanFull(),

                                    TextEntry::make('email')
                                        ->label(__('admin.email_address'))
                                        ->icon('heroicon-m-envelope')
                                        ->url(fn (User $record): string => "mailto:{$record->email}")
                                        ->extraAttributes([
                                            'class' => 'min-w-0 break-all',
                                        ]),

                                    TextEntry::make('status')
                                        ->label(__('admin.account_status'))
                                        ->badge()
                                        ->getStateUsing(fn (User $record): string => $record->is_banned ? __('admin.banned') : __('admin.active_customer'))
                                        ->color(fn (User $record): string => $record->is_banned ? 'danger' : 'success'),
                                ]),
                        ])
                            ->extraAttributes([
                                'class' => 'flex flex-col sm:flex-row gap-5 items-start w-full min-w-0',
                            ]),
                    ]),

                // 2. Full Account Details in a Clean 2-Column Grid
                Section::make(__('admin.account_details'))
                    ->icon('heroicon-m-identification')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                        ])
                            ->extraAttributes([
                                'class' => 'w-full min-w-0',
                            ])
                            ->schema([
                                TextEntry::make('first_name')
                                    ->label(__('admin.first_name'))
                                    ->placeholder(__('admin.not_available')),

                                TextEntry::make('last_name')
                                    ->label(__('admin.last_name'))
                                    ->placeholder(__('admin.not_available')),

                                TextEntry::make('phone_number')
                                    ->label(__('admin.phone_number'))
                                    ->icon('heroicon-m-phone')
                                    ->placeholder(__('admin.not_provided'))
                                    ->url(fn (User $record): ?string => $record->phone_number ? "tel:{$record->phone_number}" : null),

                                TextEntry::make('email_verified_at')
                                    ->label(__('admin.verified_at'))
                                    ->icon('heroicon-m-check-badge')
                                    ->placeholder(__('admin.unverified'))
                                    ->formatStateUsing(function ($state): string {
                                        if (! $state) {
                                            return __('admin.unverified');
                                        }
                                        $date = Carbon::parse($state)->timezone('Asia/Phnom_Penh');

                                        return $date->locale(app()->getLocale())->translatedFormat('M d, Y - h:i A');
                                    }),

                                TextEntry::make('created_at')
                                    ->label(__('admin.registered'))
                                    ->icon('heroicon-m-calendar')
                                    ->formatStateUsing(function ($state): string {
                                        if (! $state) {
                                            return '—';
                                        }
                                        $date = Carbon::parse($state)->timezone('Asia/Phnom_Penh');

                                        return $date->locale(app()->getLocale())->translatedFormat('M d, Y - h:i A').' ('.$date->diffForHumans().')';
                                    }),

                                TextEntry::make('inquiries_count')
                                    ->label(__('admin.total_inquiries'))
                                    ->icon('heroicon-m-chat-bubble-bottom-center-text')
                                    ->badge()
                                    ->color('gray')
                                    ->getStateUsing(fn (User $record): string => __('admin.submitted_count', ['count' => $record->inquiries()->count()])),
                            ]),
                    ]),
            ]);
    }
}
