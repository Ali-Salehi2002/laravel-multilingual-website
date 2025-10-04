<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ClientOrderController;
use App\Http\Controllers\Admin\DailyConcreteSaleController;
use App\Http\Controllers\Admin\DailyCustomerController;
use App\Http\Controllers\Admin\DailyFoodController;
use App\Http\Controllers\Admin\DailyInputIngredientController;
use App\Http\Controllers\Admin\DailyInventoryController;
use App\Http\Controllers\Admin\DailyMachineryBreakdownController;
use App\Http\Controllers\Admin\DailyMachineryController;
use App\Http\Controllers\Admin\DailyPersonnelController;
use App\Http\Controllers\Admin\DailyReportController;
use App\Http\Controllers\Admin\HelperController;
use App\Http\Controllers\Admin\LetterController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\ProductForSaleController;
use App\Http\Controllers\Admin\ProjectsController;
use App\Http\Controllers\Admin\RecruitmentAdminController;
use App\Http\Controllers\Admin\RecyclebinController;
use App\Http\Controllers\Admin\PreviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\User\UserController;


Route::get('/', [AdminController::class, 'index'])->name('admin');
    
Route::get('/icons' , function() {
    return view('admin.assets.icons');
});
Route::get('/buttons' , function() {
    return view('admin.assets.buttons');
});
Route::get('/forms' , function() {
    return view('admin.assets.forms');
});
Route::get('/cards' , function() {
    return view('admin.assets.cards');
});
Route::get('/typography' , function() {
    return view('admin.assets.typography');
});

Route::resource('blogs', BlogController::class);

Route::resource('products', ProductController::class)->except(['show']);

Route::resource('categories', CategoryController::class)->except(['show']);

Route::resource('projects', ProjectsController::class)->except(['show']);

Route::resource('sale/products', ProductForSaleController::class)   ->names([
            'index' => 'sale.products.index',
            'create' => 'sale.products.create',
            'store' => 'sale.products.store',
            'edit' => 'sale.products.edit',
            'update' => 'sale.products.update',
            'destroy' => 'sale.products.destroy',
        ])->except(['show']);;


Route::resource('sales', SalesController::class);
// Add follow-ups
Route::get('sales/{sale}/followups/create', [SalesController::class, 'followupsCreate'])->name('followups.create');
Route::post('sales/{sale}/followups', [SalesController::class, 'followupsStore'])->name('followups.store');
Route::get('/sales/{sale}/final', [SalesController::class, 'finalResult'])->name('sales.final');
Route::post('/sales/{sale}/final', [SalesController::class, 'updateFinalResult'])->name('sales.final.update');

Route::get('/letter/{sale}', [SalesController::class, 'letter'])->name('letter.show');

Route::post('attribute/values' , [AttributeController::class , 'getValues']);

Route::get('/recruitment' , [RecruitmentAdminController::class , 'all'])->name('recruitment.index');
Route::get('/recruitment/{recruitment}' , [RecruitmentAdminController::class , 'details'])->name('recruitment.details');

Route::get('/recyclebin' , [RecyclebinController::class , 'index']);
Route::get('/recyclebin/blog/{blog}' , [RecyclebinController::class , 'blogsrestore']);
Route::get('/recyclebin/product/{product}' , [RecyclebinController::class , 'productsrestore']);
Route::get('/recyclebin/project/{project}' , [RecyclebinController::class , 'projectsrestore']);
Route::get('/recyclebin/blogdelete/{blog}' , [RecyclebinController::class , 'blogsdelete']);
Route::get('/recyclebin/productdelete/{product}' , [RecyclebinController::class , 'productsdelete']);
Route::get('/recyclebin/projectdelete/{project}' , [RecyclebinController::class , 'projectsdelete']);

Route::get('/preview' , [PreviewController::class , 'index'])->name('preview.index');
Route::get('/preview/blog/{blog}' , [PreviewController::class , 'blogactivation']);
Route::get('/preview/product/{product}' , [PreviewController::class , 'productactivation']);
Route::get('/preview/project/{project}' , [PreviewController::class , 'projectactivation']);

Route::resource('client_orders', ClientOrderController::class)
        ->only(['index', 'show', 'destroy']);


Route::resource('users', UserController::class);

Route::resource('permissions', PermissionController::class);
Route::get('users/{user}/permissions', [\App\Http\Controllers\Admin\User\PermissionController::class, 'editUserPermissions'])->name('users.permissions.edit');
Route::post('users/{user}/permissions', [\App\Http\Controllers\Admin\User\PermissionController::class, 'updateUserPermissions'])->name('users.permissions.update');

Route::resource('daily-reports', DailyReportController::class);
Route::get('/daily-reports/hub', [DailyReportController::class, 'hub'])->name('daily-reports.hub');
Route::resource('daily-personnels', DailyPersonnelController::class);
Route::resource('daily-foods', DailyFoodController::class)->except(['index', 'show']);
Route::resource('daily-inventories', DailyInventoryController::class)->except(['index', 'show']);
Route::resource('daily-input-ingredients', DailyInputIngredientController::class)->except(['index', 'show']);
Route::resource('daily-concrete-sales', DailyConcreteSaleController::class)->except(['show']);
Route::resource('daily-machineries', DailyMachineryController::class)->except(['index', 'show']);
Route::resource('daily-machinery-breakdowns', DailyMachineryBreakdownController::class)->except(['index', 'show']);
// Report page
Route::get('daily-concrete-sales/report', [DailyConcreteSaleController::class, 'report'])
    ->name('daily-concrete-sales.report');
// routes/web.php
Route::get('helpers', [HelperController::class, 'index'])
    ->name('helpers.index');

    Route::get('daily-customers', [DailyCustomerController::class, 'index'])->name('daily.customers.index');
    Route::get('daily-customers/create', [DailyCustomerController::class, 'create'])->name('daily.customers.create');
    Route::post('daily-customers', [DailyCustomerController::class, 'store'])->name('daily.customers.store');
    Route::get('daily-customers/{daily_customer}/edit', [DailyCustomerController::class, 'edit'])->name('daily.customers.edit');
    Route::put('daily-customers/{daily_customer}', [DailyCustomerController::class, 'update'])->name('daily.customers.update');
    Route::delete('daily-customers/{daily_customer}', [DailyCustomerController::class, 'destroy'])->name('daily.customers.destroy');
    Route::get('/customer-picker', [DailyCustomerController::class, 'picker'])->name('customer.picker');
    Route::get('/customer-picker/search', [DailyCustomerController::class, 'search'])->name('customer.picker.search');
    Route::get('/reports/monthly-user', [DailyConcreteSaleController::class, 'monthlyUserReport'])
        ->name('reports.monthly-user');
    Route::post('/daily-concrete-sales/import', [DailyConcreteSaleController::class, 'import'])
    ->name('daily-concrete-sales.import');
    
 Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');