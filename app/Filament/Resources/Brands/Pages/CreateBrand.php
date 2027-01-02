<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandResource;
use Filament\Resources\Pages\CreateRecord;

// Saves the single name defined by BrandForm.
class CreateBrand extends CreateRecord
{
    protected static string $resource = BrandResource::class;
}
