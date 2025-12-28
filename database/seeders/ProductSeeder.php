<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to allow truncation if needed
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Product::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $products = [
            [
                'name' => 'مصحف التجويد الملون',
                'price_points' => 150,
                'description' => 'مصحف فاخر يساعد على تعلم أحكام التجويد بالألوان.',
                'stock' => 50,
            ],
            [
                'name' => 'قلم القارئ الإلكتروني',
                'price_points' => 450,
                'description' => 'قلم ناطق يساعد في تصحيح التلاوة وسماع التفسير.',
                'stock' => 20,
            ],
            [
                'name' => 'سجادة صلاة طبية فاخرة',
                'price_points' => 200,
                'description' => 'سجادة مريحة جداً للمساعدة على الخشوع والراحة.',
                'stock' => 30,
            ],
            [
                'name' => 'حامل مصحف خشبي منقوش',
                'price_points' => 120,
                'description' => 'حامل خشبي بتصميم إسلامي أنيق للقراءة المريحة.',
                'stock' => 40,
            ],
            [
                'name' => 'ساعة ذكية بمواقيت الأذان',
                'price_points' => 350,
                'description' => 'ساعة تنبهك لمواعيد الصلاة والأذكار اليومية.',
                'stock' => 15,
            ],
            [
                'name' => 'سماعات بلوتوث لاسلكية',
                'price_points' => 250,
                'description' => 'مثالية للاستماع إلى تلاوات القراء ومراجعة الحفظ.',
                'stock' => 25,
            ],
            [
                'name' => 'مجموعة المسواك الطبيعي',
                'price_points' => 50,
                'description' => 'حقيبة صغيرة تحتوي على مساويك طازجة ومنظفة.',
                'stock' => 100,
            ],
            [
                'name' => 'لوحة "وإنك لعلى خلق عظيم"',
                'price_points' => 300,
                'description' => 'لوحة جدارية فنية لتزيين غرفتك بذكر الله.',
                'stock' => 10,
            ],
            [
                'name' => 'صندوق تمور ملكي فاخر',
                'price_points' => 100,
                'description' => 'مكافأة لذيذة وصحية بعد جلسات الحفظ المجهدة.',
                'stock' => 60,
            ],
            [
                'name' => 'درع "حافظ القرآن" الذهبي',
                'price_points' => 500,
                'description' => 'درع تذكاري محفور باسمك للتميز في الحفظ.',
                'stock' => 5,
            ],
            [
                'name' => 'موسوعة قصص الأنبياء',
                'price_points' => 180,
                'description' => 'طبعة ملونة ومشوقة لتعلم سير الأنبياء عليهم السلام.',
                'stock' => 35,
            ],
            [
                'name' => 'قسيمة مشتريات للمكتبة',
                'price_points' => 400,
                'description' => 'قسيمة شرائية بقيمة 100 ريال لاختيار ما تحب من كتب وأدوات.',
                'stock' => 50,
            ],
        ];

        foreach ($products as $product) {
            // Using a default placeholder image path
            Product::create(array_merge($product, ['image_url' => 'products/default.jpg']));
        }
    }
}
