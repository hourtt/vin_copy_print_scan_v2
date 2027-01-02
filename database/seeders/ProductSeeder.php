<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\PrinterModel;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Seeds sellable store inventory across all categories (Printers, Toners, Inks, Papers).
     *
     * IMPORTANT:
     * - Must run AFTER CategorySeeder, BrandSeeder, and PrinterModelSeeder.
     * - Step 1: Inserts all buyable products into `products` (works independently).
     * - Step 2: `attachCompatibleModels()` links Toners/Inks to `printer_models`
     *           via the `product_compatible_models` pivot table.
     */

    use BackfillsDemoTranslations;

    public function run(): void
    {
        // A wholly empty catalog is a fresh install. On a populated catalog, only
        // backfill existing demo rows; missing slugs may have been deleted by an admin.
        $seedMissingProducts = ! Product::withTrashed()->exists();
        $products = [
            //  Printers
            ['category' => 'printers', 'brand' => 'HP', 'name' => 'HP LaserJet Pro M404dn', 'price' => 349.00, 'stock' => 12, 'featured' => true, 'specs' => ['Print Speed' => '38 ppm', 'Connectivity' => 'Ethernet, USB', 'Duplex' => 'Automatic', 'Monthly Duty Cycle' => '80,000 pages']],
            ['category' => 'printers', 'brand' => 'HP', 'name' => 'HP LaserJet MFP M428fdw', 'price' => 449.00, 'stock' => 8, 'featured' => true, 'specs' => ['Type' => 'All-in-One', 'Print Speed' => '40 ppm', 'Connectivity' => 'WiFi, Ethernet, USB', 'Duplex' => 'Automatic']],
            ['category' => 'printers', 'brand' => 'Canon', 'name' => 'Canon PIXMA G3020', 'price' => 189.00, 'stock' => 20, 'featured' => false, 'specs' => ['Type' => 'Inkjet MFP', 'Print Speed' => '11 ipm (B&W)', 'Ink System' => 'Integrated EcoTank', 'Connectivity' => 'WiFi, USB']],
            ['category' => 'printers', 'brand' => 'Canon', 'name' => 'Canon imageCLASS MF445dw', 'price' => 379.00, 'stock' => 6, 'featured' => false, 'specs' => ['Print Speed' => '40 ppm', 'Connectivity' => 'WiFi, USB', 'Duplex' => 'Automatic', 'Display' => '5-inch Color LCD']],
            ['category' => 'printers', 'brand' => 'Brother', 'name' => 'Brother HL-L2350DW', 'price' => 149.00, 'stock' => 25, 'featured' => true, 'specs' => ['Print Speed' => '32 ppm', 'Connectivity' => 'WiFi, USB', 'Duplex' => 'Automatic', 'Resolution' => '2400 x 600 dpi']],
            ['category' => 'printers', 'brand' => 'Brother', 'name' => 'Brother MFC-L2750DW', 'price' => 249.00, 'stock' => 10, 'featured' => false, 'specs' => ['Type' => 'All-in-One', 'Print Speed' => '36 ppm', 'Connectivity' => 'WiFi, Ethernet, USB', 'ADF' => '50-sheet']],
            ['category' => 'printers', 'brand' => 'Epson', 'name' => 'Epson EcoTank L3250', 'price' => 219.00, 'stock' => 15, 'featured' => false, 'specs' => ['Type' => 'Inkjet MFP', 'Ink System' => 'EcoTank', 'Connectivity' => 'WiFi, USB', 'Scan Resolution' => '1200 dpi']],

            //  Toners
            ['category' => 'toners', 'brand' => 'HP', 'name' => 'HP 26A Black Toner (CF226A)', 'price' => 89.00, 'stock' => 40, 'featured' => true, 'specs' => ['Yield' => '3,100 pages', 'Color' => 'Black', 'Compatible Printers' => 'M402, M426 series']],
            ['category' => 'toners', 'brand' => 'HP', 'name' => 'HP 58A Black Toner (CF258A)', 'price' => 79.00, 'stock' => 35, 'featured' => false, 'specs' => ['Yield' => '3,000 pages', 'Color' => 'Black', 'Compatible Printers' => 'M404, M428 series']],
            ['category' => 'toners', 'brand' => 'HP', 'name' => 'HP 26X High Yield Toner (CF226X)', 'price' => 125.00, 'stock' => 20, 'featured' => false, 'specs' => ['Yield' => '9,000 pages', 'Color' => 'Black', 'Compatible Printers' => 'M402, M426 series']],
            ['category' => 'toners', 'brand' => 'Canon', 'name' => 'Canon Cartridge 054 Black', 'price' => 95.00, 'stock' => 30, 'featured' => false, 'specs' => ['Yield' => '1,500 pages', 'Color' => 'Black', 'Compatible Printers' => 'MF445, MF455 series']],
            ['category' => 'toners', 'brand' => 'Canon', 'name' => 'Canon Cartridge 054H High Yield', 'price' => 130.00, 'stock' => 18, 'featured' => false, 'specs' => ['Yield' => '3,100 pages', 'Color' => 'Black', 'Compatible Printers' => 'MF445, MF455 series']],
            ['category' => 'toners', 'brand' => 'Brother', 'name' => 'Brother TN-2480 Toner', 'price' => 55.00, 'stock' => 50, 'featured' => true, 'specs' => ['Yield' => '3,000 pages', 'Color' => 'Black', 'Compatible Printers' => 'HL-L2350, MFC-L2750 series']],
            ['category' => 'toners', 'brand' => 'Brother', 'name' => 'Brother TN-2430 Standard Toner', 'price' => 45.00, 'stock' => 45, 'featured' => false, 'specs' => ['Yield' => '1,200 pages', 'Color' => 'Black', 'Compatible Printers' => 'HL-L2350, MFC-L2750 series']],
            ['category' => 'toners', 'brand' => 'Samsung', 'name' => 'Samsung MLT-D111S Toner', 'price' => 39.00, 'stock' => 22, 'featured' => false, 'specs' => ['Yield' => '1,000 pages', 'Color' => 'Black', 'Compatible Printers' => 'Xpress M2020, M2070 series']],

            //  Ink Cartridges
            ['category' => 'ink-cartridges', 'brand' => 'HP', 'name' => 'HP 682 Black Ink Cartridge', 'price' => 15.00, 'stock' => 80, 'featured' => true, 'specs' => ['Yield' => '480 pages', 'Color' => 'Black', 'Compatible Printers' => 'DeskJet 2335, 2775, 4175']],
            ['category' => 'ink-cartridges', 'brand' => 'HP', 'name' => 'HP 682 Tri-color Ink Cartridge', 'price' => 17.00, 'stock' => 75, 'featured' => false, 'specs' => ['Yield' => '200 pages', 'Color' => 'Tri-color', 'Compatible Printers' => 'DeskJet 2335, 2775, 4175']],
            ['category' => 'ink-cartridges', 'brand' => 'Canon', 'name' => 'Canon PG-47 Black Ink', 'price' => 14.00, 'stock' => 60, 'featured' => false, 'specs' => ['Yield' => '400 pages', 'Color' => 'Black', 'Compatible Printers' => 'PIXMA E400, E480, TS307']],
            ['category' => 'ink-cartridges', 'brand' => 'Canon', 'name' => 'Canon CL-57 Color Ink', 'price' => 16.00, 'stock' => 55, 'featured' => false, 'specs' => ['Yield' => '350 pages', 'Color' => 'Color', 'Compatible Printers' => 'PIXMA E400, E480, TS307']],
            ['category' => 'ink-cartridges', 'brand' => 'Epson', 'name' => 'Epson 003 Black Ink Bottle', 'price' => 12.00, 'stock' => 100, 'featured' => true, 'specs' => ['Yield' => '7,500 pages', 'Color' => 'Black', 'Compatible Printers' => 'EcoTank L3110, L3150, L3250']],
            ['category' => 'ink-cartridges', 'brand' => 'Epson', 'name' => 'Epson 003 CMY Color Ink Set', 'price' => 38.00, 'stock' => 90, 'featured' => false, 'specs' => ['Yield' => '5,000 pages', 'Color' => 'CMY Set', 'Compatible Printers' => 'EcoTank L3110, L3150, L3250']],

            //  Papers
            ['category' => 'papers', 'brand' => null, 'name' => 'A4 80gsm Multipurpose Paper (500 sheets)', 'price' => 8.50, 'stock' => 200, 'featured' => true, 'specs' => ['Size' => 'A4 (210×297mm)', 'Weight' => '80 gsm', 'Sheets per Ream' => '500', 'Brightness' => '104%']],
            ['category' => 'papers', 'brand' => null, 'name' => 'A4 80gsm Multipurpose Paper (5 Reams)', 'price' => 39.00, 'stock' => 80, 'featured' => false, 'specs' => ['Size' => 'A4 (210×297mm)', 'Weight' => '80 gsm', 'Total Sheets' => '2,500', 'Brightness' => '104%']],
            ['category' => 'papers', 'brand' => null, 'name' => 'A3 80gsm Printing Paper (500 sheets)', 'price' => 16.00, 'stock' => 60, 'featured' => false, 'specs' => ['Size' => 'A3 (297×420mm)', 'Weight' => '80 gsm', 'Sheets per Ream' => '500', 'Brightness' => '102%']],
            ['category' => 'papers', 'brand' => null, 'name' => 'A4 90gsm Premium Paper (500 sheets)', 'price' => 11.00, 'stock' => 120, 'featured' => false, 'specs' => ['Size' => 'A4 (210×297mm)', 'Weight' => '90 gsm', 'Sheets per Ream' => '500', 'Finish' => 'Smooth']],
            ['category' => 'papers', 'brand' => null, 'name' => 'A4 Photo Glossy Paper 200gsm (20 sheets)', 'price' => 6.50, 'stock' => 150, 'featured' => false, 'specs' => ['Size' => 'A4', 'Weight' => '200 gsm', 'Finish' => 'High Gloss', 'Compatibility' => 'Inkjet Printers']],
        ];

        foreach ($products as $item) {
            $category = Category::where('slug', $item['category'])->first();
            $brand = $item['brand'] ? Brand::where('slug', Str::slug($item['brand']))->first() : null;

            if (! $category) {
                continue; // Skip if category doesn't exist (shouldn't happen after CategorySeeder)
            }

            $slug = Str::slug($item['name']);
            $descriptions = $this->getDescriptions($item['category'], $item['name']);
            $values = [
                'category_id' => $category->id,
                'brand_id' => $brand?->id,
                'name' => $item['name'],
                'slug' => $slug,
                'description' => $descriptions,
                'price' => $item['price'],
                'stock' => $item['stock'],
                'image' => null,
                'specifications' => $item['specs'],
                'is_featured' => $item['featured'],
            ];

            $product = Product::where('slug', $slug)->first();
            if ($product) {
                $this->backfillTranslations($product, [
                    'description' => $descriptions,
                ]);
            } elseif ($seedMissingProducts && ! Product::withTrashed()->where('slug', $slug)->exists()) {
                Product::create($values);
            }
        }

        //  Attach compatible printer models to toners and ink cartridges
        $this->attachCompatibleModels();
    }

    /**
     * Link toners and inks to their compatible printer models.
     */
    private function attachCompatibleModels(): void
    {
        $compatibilityMap = [
            // HP toners
            'HP 26A Black Toner (CF226A)' => ['hp-laserjet-pro-m404dn', 'hp-laserjet-mfp-m428fdw'],
            'HP 58A Black Toner (CF258A)' => ['hp-laserjet-pro-m404dn', 'hp-laserjet-mfp-m428fdw'],
            'HP 26X High Yield Toner (CF226X)' => ['hp-laserjet-pro-m404dn', 'hp-laserjet-mfp-m428fdw'],
            // Canon toners
            'Canon Cartridge 054 Black' => ['canon-imageclass-mf445dw', 'canon-imageclass-mf455dw'],
            'Canon Cartridge 054H High Yield' => ['canon-imageclass-mf445dw', 'canon-imageclass-mf455dw'],
            // Brother toners
            'Brother TN-2480 Toner' => ['brother-hl-l2350dw', 'brother-mfc-l2750dw', 'brother-dcp-l2550dw'],
            'Brother TN-2430 Standard Toner' => ['brother-hl-l2350dw', 'brother-mfc-l2750dw'],
            // Samsung toners
            'Samsung MLT-D111S Toner' => ['samsung-xpress-m2020', 'samsung-xpress-m2070', 'samsung-xpress-m2070fw'],
            // HP inks
            'HP 682 Black Ink Cartridge' => ['hp-deskjet-2335', 'hp-deskjet-2775', 'hp-deskjet-ink-advantage-4175'],
            'HP 682 Tri-color Ink Cartridge' => ['hp-deskjet-2335', 'hp-deskjet-2775', 'hp-deskjet-ink-advantage-4175'],
            // Canon inks
            'Canon PG-47 Black Ink' => ['canon-pixma-e400', 'canon-pixma-e480', 'canon-pixma-ts307'],
            'Canon CL-57 Color Ink' => ['canon-pixma-e400', 'canon-pixma-e480', 'canon-pixma-ts307'],
            // Epson inks
            'Epson 003 Black Ink Bottle' => ['epson-ecotank-l3110', 'epson-ecotank-l3150', 'epson-ecotank-l3250'],
            'Epson 003 CMY Color Ink Set' => ['epson-ecotank-l3110', 'epson-ecotank-l3150', 'epson-ecotank-l3250'],
        ];

        foreach ($compatibilityMap as $productName => $modelSlugs) {
            $product = Product::where('slug', Str::slug($productName))->first();
            if (!$product) {
                continue;
            }

            $printerModelIds = PrinterModel::whereIn('slug', $modelSlugs)->pluck('id')->toArray();
            if (!empty($printerModelIds)) {
                $product->compatibleModels()->syncWithoutDetaching($printerModelIds);
            }
        }
    }

    /**
     * Supplies localized copy to products/show.blade.php while leaving the product title unchanged.
     *
     * @return array<string, string>
     */
    private function getDescriptions(string $categorySlug, string $productName): array
    {
        $englishDescriptions = [
            'printers' => "The {$productName} delivers professional-quality printing for demanding office environments. Designed for reliability and speed, it handles high-volume print jobs with ease.",
            'toners' => "Genuine {$productName} cartridge engineered for optimal performance with compatible printers. Delivers sharp, fade-resistant prints with consistent page yield.",
            'ink-cartridges' => "The {$productName} produces vibrant colours and crisp black text. Formulated for use with compatible inkjet printers to deliver reliable, smear-resistant output.",
            'papers' => "{$productName} is ideal for everyday office printing. Acid-free and compatible with laser and inkjet printers for clear, professional documents.",
            'accessories' => "{$productName} is a quality accessory designed to extend the life and performance of your printing equipment.",
        ];

        $english = $englishDescriptions[$categorySlug] ?? "Quality {$productName} for professional printing needs.";
        $kind = match ($categorySlug) {
            'printers' => ['en' => 'printer', 'km' => 'ម៉ាស៊ីនព្រីន', 'zh_CN' => '打印机'],
            'toners' => ['en' => 'toner cartridge', 'km' => 'ប្រអប់ម្សៅទឹកថ្នាំ', 'zh_CN' => '墨粉盒'],
            'ink-cartridges' => ['en' => 'ink cartridge', 'km' => 'ប្រអប់ទឹកថ្នាំ', 'zh_CN' => '墨盒'],
            'papers' => ['en' => 'printing paper', 'km' => 'ក្រដាសព្រីន', 'zh_CN' => '打印纸'],
            default => ['en' => 'printing accessory', 'km' => 'គ្រឿងបន្ថែមសម្រាប់ម៉ាស៊ីនព្រីន', 'zh_CN' => '打印配件'],
        };

        $localizedDescriptions = [
            'printers' => [
                'km' => "{$productName} ផ្តល់គុណភាពបោះពុម្ពល្អសម្រាប់គេហដ្ឋាន និងការិយាល័យ។ វារចនាឡើងដើម្បីបោះពុម្ពបានរហ័ស និងទុកចិត្តបាន ទោះបីជាបោះពុម្ពក្នុងបរិមាណច្រើនក៏ដោយ។",
                'zh_CN' => "{$productName} 为家庭和办公环境提供可靠、高速的高品质打印体验，即使处理大量打印任务也能轻松胜任。",
            ],
            'toners' => [
                'km' => "ប្រអប់ម្សៅទឹកថ្នាំ {$productName} ត្រូវបានរចនាឡើងសម្រាប់ម៉ាស៊ីនព្រីនដែលត្រូវគ្នា ផ្តល់អក្សរច្បាស់ ពណ៌ជាប់បានយូរ និងចំនួនទំព័របោះពុម្ពស្ថិរភាព។",
                'zh_CN' => "{$productName} 墨粉盒专为兼容打印机设计，打印清晰耐久，并提供稳定的页面输出量。",
            ],
            'ink-cartridges' => [
                'km' => "{$productName} ផ្តល់ពណ៌រស់រវើក និងអក្សរខ្មៅច្បាស់។ ទឹកថ្នាំនេះសម្រាប់ម៉ាស៊ីនព្រីនដែលត្រូវគ្នា ជួយឱ្យការបោះពុម្ពបានជាប់ល្អ និងទុកចិត្តបាន។",
                'zh_CN' => "{$productName} 墨盒呈现鲜艳色彩和清晰黑字，适用于兼容打印机，打印效果稳定且不易晕染。",
            ],
            'papers' => [
                'km' => "{$productName} សាកសមសម្រាប់ការបោះពុម្ពឯកសារការិយាល័យប្រចាំថ្ងៃ។ ក្រដាសគុណភាពខ្ពស់នេះប្រើបានជាមួយម៉ាស៊ីនឡាស៊ែរ និងម៉ាស៊ីនបាញ់ទឹកថ្នាំ។",
                'zh_CN' => "{$productName} 适合日常办公打印，可用于激光和喷墨打印机，呈现清晰专业的文档效果。",
            ],
            'accessories' => [
                'km' => "{$productName} ជាគ្រឿងបន្ថែមគុណភាពល្អ ដែលជួយថែរក្សា និងបង្កើនប្រសិទ្ធភាពឧបករណ៍បោះពុម្ពរបស់អ្នក។",
                'zh_CN' => "{$productName} 是优质打印配件，有助于维护打印设备并提升其使用性能。",
            ],
        ];

        return [
            'en' => $english,
            'km' => "{$kind['km']} {$productName}៖ ".$localizedDescriptions[$categorySlug]['km'],
            'zh_CN' => "{$kind['zh_CN']} {$productName}：".$localizedDescriptions[$categorySlug]['zh_CN'],
        ];
    }
}
