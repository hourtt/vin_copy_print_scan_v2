<?php

namespace App\Observers;

use App\Models\PrinterModel;
use App\Services\Catalog\LocalizedCatalogCache;

class PrinterModelObserver
{
    public function saved(PrinterModel $printerModel): void
    {
        $this->flushPrinterCaches();
    }

    public function deleted(PrinterModel $printerModel): void
    {
        $this->flushPrinterCaches();
    }

    private function flushPrinterCaches(): void
    {
        LocalizedCatalogCache::forget('printer_brands_list');
    }
}
