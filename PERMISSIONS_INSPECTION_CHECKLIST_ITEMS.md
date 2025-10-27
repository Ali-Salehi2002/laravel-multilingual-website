# صلاحیت‌های لازم برای صفحه موارد چک لیست بازرسی
# Permissions for Inspection Checklist Items

## لیست صلاحیت‌ها / Permissions List

این صلاحیت‌ها باید به جدول `permissions` اضافه شوند:

### 1. مشاهده موارد چک لیست
```
Name: inspection-checklist-items-view
Display Name: مشاهده موارد چک لیست
Description: دسترسی به صفحه لیست موارد چک لیست بازرسی
```

### 2. ایجاد مورد چک لیست
```
Name: inspection-checklist-items-create
Display Name: ایجاد مورد چک لیست
Description: دسترسی به افزودن مورد جدید چک لیست
```

### 3. ویرایش مورد چک لیست
```
Name: inspection-checklist-items-edit
Display Name: ویرایش مورد چک لیست
Description: دسترسی به ویرایش موارد چک لیست
```

### 4. حذف مورد چک لیست
```
Name: inspection-checklist-items-delete
Display Name: حذف مورد چک لیست
Description: دسترسی به حذف موارد چک لیست
```

---

## SQL برای اضافه کردن صلاحیت‌ها

```sql
INSERT INTO `permissions` (`name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES
('inspection-checklist-items-view', 'مشاهده موارد چک لیست', 'دسترسی به صفحه لیست موارد چک لیست بازرسی', NOW(), NOW()),
('inspection-checklist-items-create', 'ایجاد مورد چک لیست', 'دسترسی به افزودن مورد جدید چک لیست', NOW(), NOW()),
('inspection-checklist-items-edit', 'ویرایش مورد چک لیست', 'دسترسی به ویرایش موارد چک لیست', NOW(), NOW()),
('inspection-checklist-items-delete', 'حذف مورد چک لیست', 'دسترسی به حذف موارد چک لیست', NOW(), NOW());
```

---

## استفاده در Laravel Seeder

```php
use App\Models\Permission;

Permission::create([
    'name' => 'inspection-checklist-items-view',
    'display_name' => 'مشاهده موارد چک لیست',
    'description' => 'دسترسی به صفحه لیست موارد چک لیست بازرسی'
]);

Permission::create([
    'name' => 'inspection-checklist-items-create',
    'display_name' => 'ایجاد مورد چک لیست',
    'description' => 'دسترسی به افزودن مورد جدید چک لیست'
]);

Permission::create([
    'name' => 'inspection-checklist-items-edit',
    'display_name' => 'ویرایش مورد چک لیست',
    'description' => 'دسترسی به ویرایش موارد چک لیست'
]);

Permission::create([
    'name' => 'inspection-checklist-items-delete',
    'display_name' => 'حذف مورد چک لیست',
    'description' => 'دسترسی به حذف موارد چک لیست'
]);
```

---

## محافظت شده با صلاحیت‌ها در صفحه

### 1. مشاهده کل صفحه
- صلاحیت: `inspection-checklist-items-view`
- اگر کاربر این صلاحیت را نداشته باشد، پیام "دسترسی محدود" نمایش داده می‌شود

### 2. دکمه "افزودن مورد"
- صلاحیت: `inspection-checklist-items-create`
- اگر کاربر این صلاحیت را نداشته باشد، دکمه نمایش داده نمی‌شود

### 3. دکمه "ویرایش" (در هر سطر)
- صلاحیت: `inspection-checklist-items-edit`
- اگر کاربر این صلاحیت را نداشته باشد، دکمه نمایش داده نمی‌شود

### 4. دکمه "حذف" (در هر سطر)
- صلاحیت: `inspection-checklist-items-delete`
- اگر کاربر این صلاحیت را نداشته باشد، دکمه نمایش داده نمی‌شود

---

## توجه مهم

⚠️ **محافظت در Controller نیز الزامی است**

علاوه بر محافظت در View، حتماً باید در Controller هم این صلاحیت‌ها را بررسی کنید:

```php
// در InspectionChecklistItemController

public function index()
{
    $this->authorize('inspection-checklist-items-view');
    // ...
}

public function create()
{
    $this->authorize('inspection-checklist-items-create');
    // ...
}

public function edit($id)
{
    $this->authorize('inspection-checklist-items-edit');
    // ...
}

public function destroy($id)
{
    $this->authorize('inspection-checklist-items-delete');
    // ...
}
```

یا استفاده از Middleware در Constructor:

```php
public function __construct()
{
    $this->middleware('permission:inspection-checklist-items-view')->only(['index', 'show']);
    $this->middleware('permission:inspection-checklist-items-create')->only(['create', 'store']);
    $this->middleware('permission:inspection-checklist-items-edit')->only(['edit', 'update']);
    $this->middleware('permission:inspection-checklist-items-delete')->only(['destroy']);
}
```

---

## نحوه اختصاص صلاحیت به نقش

```php
use App\Models\Role;
use App\Models\Permission;

$adminRole = Role::where('name', 'admin')->first();

$permissions = Permission::whereIn('name', [
    'inspection-checklist-items-view',
    'inspection-checklist-items-create',
    'inspection-checklist-items-edit',
    'inspection-checklist-items-delete'
])->get();

$adminRole->syncPermissions($permissions);
```

