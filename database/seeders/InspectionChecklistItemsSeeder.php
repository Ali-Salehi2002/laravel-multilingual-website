<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InspectionChecklistItemsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now()->toDateTimeString();

        $items = [
            ['item_number' => 1,  'item_title' => 'سالم بودن بدنه , شاسی , فنر , پلکان کابین', 'is_active' => 1],
            ['item_number' => 2,  'item_title' => 'سالم بودن موتور , کاپوت , باطری , استارت , دینام , سویچ , سیم کشی برق , اگزوز , پلاک', 'is_active' => 1],
            ['item_number' => 3,  'item_title' => 'سالم بودن کابین , در , قفل در ها , شیشه و پنجره ها , برف پاک کن , آب پاش و آینه ها', 'is_active' => 1],
            ['item_number' => 4,  'item_title' => 'وجود کپسول اطفای حریق پودر و گاز 6 کیلوگرمی و کیف کمک های اولیه', 'is_active' => 1],
            ['item_number' => 5,  'item_title' => 'وجود مثلث خطر جعبه ابزار و جک', 'is_active' => 1],
            ['item_number' => 6,  'item_title' => 'سالم بودن چراق جلو (نور بالا و پایین) و چراق های عقب', 'is_active' => 1],
            ['item_number' => 7,  'item_title' => 'سالم بودن چراق راهنمایی جلو و عقب و چراق ترمز و فلاشر', 'is_active' => 1],
            ['item_number' => 8,  'item_title' => 'سالم بودن چرخ ها و لاستیک ها', 'is_active' => 1],
            ['item_number' => 9,  'item_title' => 'سالم بودن گیربکس , دیفرانسیل , میل گردان , و عدم روغن ریزی آنها', 'is_active' => 1],
            ['item_number' => 10, 'item_title' => 'سالم بودن فرمان , صندلی و وجود پشتی گردن و کمربند ایمنی سالم', 'is_active' => 1],
            ['item_number' => 11, 'item_title' => 'سالم بودن اهرم دنده , پدال های گاز , ترمز پایی , کلاچ و ترمز دستی', 'is_active' => 1],
            ['item_number' => 12, 'item_title' => 'سالم بودن نشانگر دما , روغن , باد , گازوئیل , سرعت و لامپ روشنایی آنها', 'is_active' => 1],
            ['item_number' => 13, 'item_title' => 'سالم بودن ترمز های پایی چرخ ها و سالم بودن لنت ترمز و بوسترها', 'is_active' => 1],
            ['item_number' => 14, 'item_title' => 'سالم بودن پمپ باد و شیلنگ های انتقال باد به بوستر ترمزها و اتصالات مربوطه', 'is_active' => 1],
            ['item_number' => 15, 'item_title' => 'سالم بودن ترمز دستی (نگه داشتن خودرو با بار کامل در شیب)', 'is_active' => 1],
            ['item_number' => 16, 'item_title' => 'سالم بودن بوق هشدار دهنده و بلندی مناسب صدای آن', 'is_active' => 1],
            ['item_number' => 17, 'item_title' => 'سالم بودن بوق حرکت به عقب و بلندی مناسب صدای آن', 'is_active' => 1],
            ['item_number' => 18, 'item_title' => 'سالم بودن مخزن گازوئیل و شناور آن , شیلنگ های انتقال گازوئیل به موتور , فیلتر گازوئیل', 'is_active' => 1],
            ['item_number' => 19, 'item_title' => 'سالم بودن و عدم نشتی کارتر روغن موتور و سالم بودن فیلتر روغن', 'is_active' => 1],
            ['item_number' => 20, 'item_title' => 'سالم بودن پمپ هیدرولیک میکسر و عدم نشتی', 'is_active' => 1],
            ['item_number' => 21, 'item_title' => 'محکم بودن پین های اتصال میکسر به شاسی خودرو و مهاری های دوطرف دیگ', 'is_active' => 1],
            ['item_number' => 22, 'item_title' => 'ایمن بودن نردبان دسترسی به سقف میکسر و داشتن پاگرد ایمن', 'is_active' => 1],
            ['item_number' => 23, 'item_title' => 'سالم بودن موتور میکسر و عدم نشتی روغن و گازوئیل', 'is_active' => 1],
            ['item_number' => 24, 'item_title' => 'وجود حفاظ بر روی تسمه موتور میکسر', 'is_active' => 1],
            ['item_number' => 25, 'item_title' => 'سالم بودن شیلنگ های هیدرولیک پمپ هیدرولیک میکسر و اتصالات آن', 'is_active' => 1],
            ['item_number' => 26, 'item_title' => 'سالم بودن مخزن مشترک روغن هیدرولیک و آب میکسر و عدم نشتی', 'is_active' => 1],
            ['item_number' => 27, 'item_title' => 'سالم بودن قیف و اهرم تنظیم آنو قفل آن در هنگام حرکت', 'is_active' => 1],
        ];

        foreach ($items as $item) {
            DB::table('inspection_checklist_items')->insert([
                'item_number' => $item['item_number'],
                'item_title' => $item['item_title'],
                'is_active' => $item['is_active'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
