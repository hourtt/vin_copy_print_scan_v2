<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use BackfillsDemoTranslations;

    /** Seed the five demo categories before brands and products. */
    public function run(): void
    {
        $categories = [
            [
                'name' => ['en' => 'Printers', 'km' => 'ម៉ាស៊ីនព្រីន', 'zh_CN' => '打印机'],
                'slug' => 'printers',
                'description' => [
                    'en' => 'Laser and inkjet printers for home and office use.',
                    'km' => 'ម៉ាស៊ីនព្រីនឡាស៊ែរ និងម៉ាស៊ីនព្រីនបាញ់ទឹកថ្នាំសម្រាប់ប្រើនៅផ្ទះ និងការិយាល័យ។',
                    'zh_CN' => '适合家庭和办公使用的激光打印机与喷墨打印机。',
                ],
                'icon' => 'printer',
                'sort_order' => 1,
            ],
            [
                'name' => ['en' => 'Toners', 'km' => 'ប្រអប់ម្សៅទឹកថ្នាំ', 'zh_CN' => '硒鼓与墨粉盒'],
                'slug' => 'toners',
                'description' => [
                    'en' => 'Laser toner cartridges compatible with a wide range of printer models.',
                    'km' => 'ប្រអប់ម្សៅទឹកថ្នាំឡាស៊ែរសម្រាប់ម៉ាស៊ីនព្រីនជាច្រើនម៉ូដែល។',
                    'zh_CN' => '适用于多种激光打印机型号的墨粉盒。',
                ],
                'icon' => 'toner',
                'sort_order' => 2,
            ],
            [
                'name' => ['en' => 'Ink Cartridges', 'km' => 'ប្រអប់ទឹកថ្នាំ', 'zh_CN' => '喷墨墨盒'],
                'slug' => 'ink-cartridges',
                'description' => [
                    'en' => 'Inkjet ink cartridges for vivid colour and crisp black prints.',
                    'km' => 'ប្រអប់ទឹកថ្នាំសម្រាប់ម៉ាស៊ីនព្រីនបាញ់ទឹកថ្នាំ ដែលផ្តល់ពណ៌រស់រវើក និងអក្សរខ្មៅច្បាស់។',
                    'zh_CN' => '色彩鲜艳、黑色字迹清晰的喷墨打印墨盒。',
                ],
                'icon' => 'ink',
                'sort_order' => 3,
            ],
            [
                'name' => ['en' => 'Papers', 'km' => 'ក្រដាសព្រីន', 'zh_CN' => '打印纸'],
                'slug' => 'papers',
                'description' => [
                    'en' => 'High-quality A3 and A4 printing paper for all print volumes.',
                    'km' => 'ក្រដាសព្រីន A3 និង A4 គុណភាពខ្ពស់ សម្រាប់ការបោះពុម្ពគ្រប់បរិមាណ។',
                    'zh_CN' => '适合各种打印量的优质 A3 和 A4 打印纸。',
                ],
                'icon' => 'paper',
                'sort_order' => 4,
            ],
            [
                'name' => ['en' => 'Accessories', 'km' => 'គ្រឿងបន្ថែម', 'zh_CN' => '打印配件'],
                'slug' => 'accessories',
                'description' => [
                    'en' => 'Cables, maintenance kits, and other printing accessories.',
                    'km' => 'ខ្សែភ្ជាប់ ឈុតថែទាំ និងគ្រឿងបន្ថែមផ្សេងទៀតសម្រាប់ម៉ាស៊ីនព្រីន។',
                    'zh_CN' => '连接线、维护套件和其他打印配件。',
                ],
                'icon' => 'accessories',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            $record = Category::firstOrCreate(['slug' => $category['slug']], $category);

            if (! $record->wasRecentlyCreated) {
                $this->backfillTranslations($record, ['name' => $category['name'], 'description' => $category['description']]);
            }
        }
    }
}
