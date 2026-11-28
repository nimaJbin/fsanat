<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SampleCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['ابزار و تجهیزات', 'abzar-va-tajhizat'],
            ['قطعات مکانیکی', 'ghataat-mekaniki'],
            ['برق صنعتی', 'bargh-sanati'],
            ['ایمنی و حفاظت', 'imeni-va-hefazat'],
            ['تجهیزات اندازه‌گیری', 'tajhizat-andazegiri'],
            ['روانکارها و مواد مصرفی', 'ravankarha'],
            ['تجهیزات کارگاهی', 'tajhizat-kargahi'],
            ['اتوماسیون صنعتی', 'automation-sanati'],
        ])->values()->map(fn (array $item, int $index): Category => Category::updateOrCreate(
            ['slug' => $item[1]],
            [
                'name' => $item[0],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]
        ));

        $brands = collect([
            ['برند نمونه الف', 'sample-brand-a'],
            ['برند نمونه ب', 'sample-brand-b'],
            ['برند نمونه پ', 'sample-brand-p'],
            ['برند نمونه ت', 'sample-brand-t'],
            ['برند نمونه ث', 'sample-brand-th'],
            ['برند نمونه ج', 'sample-brand-j'],
            ['برند نمونه چ', 'sample-brand-ch'],
            ['برند نمونه ح', 'sample-brand-h'],
            ['برند نمونه خ', 'sample-brand-kh'],
            ['برند نمونه د', 'sample-brand-d'],
            ['برند نمونه ذ', 'sample-brand-z'],
            ['برند نمونه ر', 'sample-brand-r'],
        ])->map(fn (array $item): Brand => Brand::updateOrCreate(
            ['slug' => $item[1]],
            ['name' => $item[0], 'is_active' => true]
        ));

        $products = [
            ['FS-1001', 'دریل چکشی صنعتی ۱۰۵۰ وات با کیف حمل', 'drill-1050w', 84_500_000, 0, 0, 12],
            ['FS-1002', 'کولیس دیجیتال ۱۵۰ میلی‌متر با دقت ۰/۰۱', 'digital-caliper-150', 21_900_000, 4, 4, 2],
            ['FS-1003', 'کنتاکتور سه فاز ۲۵ آمپر بوبین ۲۲۰ ولت', 'contactor-25a', 17_800_000, 2, 2, 18],
            ['FS-1004', 'گریس نسوز پرفشار ۵۰۰ گرمی', 'high-temp-grease-500g', 8_200_000, 5, 11, 0],
            ['FS-1005', 'آچار ترکمتر ۱/۲ اینچ بازهٔ ۲۸ تا ۲۱۰ نیوتن‌متر', 'torque-wrench-1-2', 46_000_000, 0, 0, 8],
            ['FS-1006', 'بلبرینگ صنعتی سری ۶۲۰۰ با کاسه‌نمد دوطرفه', 'bearing-6200-2rs', 6_400_000, 1, 1, 45],
            ['FS-1007', 'اینورتر تک‌فاز ۲/۲ کیلووات با کنترل برداری', 'inverter-2-2kw', 118_000_000, 2, 2, 5],
            ['FS-1008', 'کفش ایمنی پنجه فولادی ضد لغزش', 'safety-shoes-steel', 19_500_000, 3, 3, 14],
            ['FS-1009', 'PLC کامپکت ۱۶ ورودی ۱۲ خروجی رله‌ای', 'compact-plc-16-12', 142_000_000, 7, 5, 4],
            ['FS-1010', 'دماسنج لیزری صنعتی تا ۵۵۰ درجه سانتی‌گراد', 'laser-thermometer-550', 24_500_000, 4, 6, 9],
            ['FS-1011', 'مینی فرز صنعتی ۱۸۰۰ وات دیمردار', 'angle-grinder-1800w', 38_900_000, 0, 7, 7],
            ['FS-1012', 'UPS رک‌مونت ۳ کاوا آنلاین با باتری داخلی', 'ups-3kva-rack', 285_000_000, 2, 8, 3],
            ['FS-1013', 'دستکش ایمنی ضد برش سطح ۵', 'cut-resistant-gloves', 4_800_000, 3, 9, 30],
            ['FS-1014', 'تسمه تایم صنعتی پروفیل HTD 5M', 'timing-belt-htd-5m', 9_600_000, 1, 10, 22],
            ['FS-1015', 'اسپری روان‌کننده و بازکننده پیچ ۴۰۰ میلی‌لیتر', 'penetrating-spray-400', 3_900_000, 5, 11, 50],
            ['FS-1016', 'میکرومتر خارجی ۰ تا ۲۵ میلی‌متر دقیق', 'micrometer-0-25', 27_400_000, 4, 1, 6],
        ];

        foreach ($products as $index => [$sku, $name, $slug, $price, $catIdx, $brandIdx, $qty]) {
            $product = Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'brand_id' => $brands[$brandIdx]->id,
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $name,
                    'price_rial' => $price,
                    'status' => ProductStatus::Active,
                    'published_at' => now()->subMinutes($index),
                ]
            );

            $product->categories()->syncWithoutDetaching([
                $categories[$catIdx]->id => ['is_primary' => true, 'sort_order' => 1],
            ]);

            $product->inventory()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity_on_hand' => $qty, 'quantity_reserved' => 0]
            );
        }
    }
}
