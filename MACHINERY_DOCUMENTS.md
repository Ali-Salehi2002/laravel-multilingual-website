# سیستم مدیریت مدارک ماشین‌آلات

این سیستم برای مدیریت مدارک ماشین‌آلات (مانند برگ سبز، کارت خودرو و ...) و پیگیری امانت‌های آنها طراحی شده است.

## نصب و راه‌اندازی

### 1. اجرای Migration‌ها

```bash
php artisan migrate
```

این دستور سه جدول زیر را ایجاد می‌کند:
- `document_places` - محل‌های نگهداری مدارک
- `machinery_documents` - مدارک هر ماشین
- `document_custody_records` - سوابق امانت مدارک

### 2. اجرای Seeder

```bash
php artisan db:seed --class=DocumentPlaceSeeder
```

این دستور محل‌های پیش‌فرض نگهداری مدارک را ایجاد می‌کند:
- دفتر مدیریت
- گاوصندوق
- دفتر حسابداری
- دفتر فنی
- انبار اسناد
- دفتر منابع انسانی

## ساختار داده‌ها

### جدول document_places
- `id` - شناسه
- `name` - نام محل
- `description` - توضیحات
- `timestamps` - تاریخ ایجاد و بروزرسانی

### جدول machinery_documents
- `id` - شناسه
- `machinery_id` - شناسه ماشین (کلید خارجی)
- `document_name` - نام مدرک (مثلاً "برگ سبز")
- `document_place_id` - شناسه محل نگهداری (کلید خارجی)
- `notes` - یادداشت
- `timestamps` - تاریخ ایجاد و بروزرسانی

### جدول document_custody_records
- `id` - شناسه
- `machinery_document_id` - شناسه مدرک (کلید خارجی)
- `delivered_to` - تحویل به (نام شخص/واحد)
- `delivery_date` - تاریخ تحویل
- `return_date` - تاریخ برگشت (nullable)
- `status` - وضعیت ('تحویل شده' یا 'برگشت داده شده')
- `notes` - یادداشت
- `timestamps` - تاریخ ایجاد و بروزرسانی

## استفاده

### 1. مشاهده مدارک یک ماشین

از صفحه لیست ماشین‌آلات، روی دکمه مدارک (آیکون سند) کلیک کنید.

### 2. افزودن مدرک جدید

1. در صفحه مدارک، روی دکمه "افزودن مدرک جدید" کلیک کنید
2. نام مدرک را وارد کنید (می‌توانید از لیست پیشنهادی انتخاب کنید)
3. محل نگهداری را انتخاب کنید
4. در صورت نیاز یادداشت اضافه کنید
5. روی "ذخیره" کلیک کنید

### 3. مشاهده لیست امانتی

از صفحه مدارک، روی دکمه "لیست امانتی" کلیک کنید.

### 4. ثبت تحویل جدید

1. در صفحه لیست امانتی، روی "ثبت تحویل جدید" کلیک کنید
2. نام شخص/واحد گیرنده را وارد کنید
3. تاریخ تحویل را وارد کنید
4. در صورت نیاز تاریخ برگشت را وارد کنید
5. وضعیت را انتخاب کنید
6. روی "ذخیره" کلیک کنید

### 5. ثبت برگشت مدرک

در صفحه لیست امانتی، برای سوابقی که وضعیت "تحویل شده" دارند، روی دکمه "ثبت برگشت" کلیک کنید.

## تنظیمات

### انواع مدارک پیش‌فرض

در فایل `config/machinery_documents.php` می‌توانید انواع مدارک پیش‌فرض را تغییر دهید:

```php
'document_types' => [
    'برگ سبز',
    'کارت خودرو',
    'بیمه نامه',
    'گواهی معاینه فنی',
    // ...
],
```

## API و Models

### MachineryDocument Model

```php
// دریافت محل نگهداری مدرک
$document->documentPlace;

// دریافت سوابق امانت
$document->custodyRecords;

// بررسی اینکه آیا مدرک در امانت است
$document->isInCustody();
```

### Machinery Model

```php
// دریافت تمام مدارک یک ماشین
$machinery->documents;

// دریافت سوابق امانت تمام مدارک
$machinery->custodyRecords;
```

### DocumentCustodyRecord Model

```php
// ثبت برگشت مدرک
$custodyRecord->markAsReturned();

// بررسی برگشت
$custodyRecord->isReturned();
```

## مسیرها (Routes)

- `GET /machineries/{machinery}/documents` - لیست مدارک
- `POST /machineries/{machinery}/documents` - افزودن مدرک
- `PUT /machineries/{machinery}/documents/{document}` - ویرایش مدرک
- `DELETE /machineries/{machinery}/documents/{document}` - حذف مدرک
- `GET /machineries/{machinery}/documents/{document}/custody` - لیست امانتی
- `POST /machineries/{machinery}/documents/{document}/custody` - ثبت تحویل
- `PUT /machineries/{machinery}/documents/{document}/custody/{custodyRecord}` - ویرایش تحویل
- `DELETE /machineries/{machinery}/documents/{document}/custody/{custodyRecord}` - حذف تحویل
- `POST /machineries/{machinery}/documents/{document}/custody/{custodyRecord}/mark-returned` - ثبت برگشت

## مجوزها (Permissions)

برای دسترسی به این بخش، کاربر باید مجوز مناسب داشته باشد. در حال حاضر از مجوزهای موجود برای ماشین‌آلات استفاده می‌شود.

