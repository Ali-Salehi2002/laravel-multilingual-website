<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    AdminController,
    AdminDashboardController,
    SalesController,
    ClientOrderController,
    PermissionController,
    User\UserController,
    User\PermissionController as UserPermissionController
};
use App\Http\Controllers\Admin\Content\{
    BlogController,
    ProductController,
    CategoryController,
    AttributeController,
    ProjectsController,
    RecruitmentAdminController,
    RecyclebinController,
    PreviewController,
};
use App\Http\Controllers\Admin\Daily\{
    DailyReportController,
    DailyPersonnelController,
    DailyFoodController,
    DailyInputMaterialController,
    DailyConcreteSaleController,
    DailyMachineryController,
    DailyMachineryBreakdownController,
};
use App\Http\Controllers\Admin\Helpers\{
    DailyCustomerController,
    HelperController,
    ProductForSaleController,
    SupplierController,
    MachineryController,
    TruckMixerInspectionController,
    InspectionChecklistItemController,
};
use App\Http\Controllers\Admin\Tender\{
    TenderController,
    TenderCommentController,
    TenderControleController,
    TenderGuaranteeController
};
use App\Http\Controllers\Admin\Machin\{
    MachineServiceController,
    MachineryAdditionalInfoController,
    VehicleInsuranceController,
    VehicleInspectionController,
    MachineryDocumentController
};
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| All admin-related routes are grouped for better structure.
*/

Route::get('/', [AdminController::class, 'index'])->name('admin');


// 🏠 Dashboard
Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// 📋 Main Section Index Pages
Route::get('/machineries-section', [AdminController::class, 'machineries'])->name('machineries.section');
Route::get('/sales-opportunities', [AdminController::class, 'salesOpportunities'])->name('sales-opportunities.index');
Route::get('/sales-opportunities-redirect', [AdminController::class, 'salesOpportunitiesRedirect'])->name('sales-opportunities.redirect');
Route::get('/helpers-data', [AdminController::class, 'helpersData'])->name('helpers-data.index');
Route::get('/tenders-redirect', [AdminController::class, 'tendersRedirect'])->name('tenders.redirect');
Route::get('/daily-sales-section', [AdminController::class, 'dailySales'])->name('daily-sales.section');
Route::get('/daily-sales-reports', [AdminController::class, 'dailySalesReports'])->name('daily-sales.reports.index');
Route::get('/daily-concrete-sales-redirect', [AdminController::class, 'dailyConcreteSalesRedirect'])->name('daily-concrete-sales.redirect');

// 📰 Content Management
Route::resources([
    'blogs'      => BlogController::class,
    'products'   => ProductController::class,
    'categories' => CategoryController::class,
    'projects'   => ProjectsController::class,
]);

// 🔖 Attributes
Route::post('attribute/values', [AttributeController::class, 'getValues'])->name('attribute.values');

// 👷 Recruitment
Route::prefix('recruitment')->name('recruitment.')->group(function () {
    Route::get('/', [RecruitmentAdminController::class, 'all'])->name('index');
    Route::get('/{recruitment}', [RecruitmentAdminController::class, 'details'])->name('details');
});

// 🗑️ Recycle Bin
Route::prefix('recyclebin')->name('recyclebin.')->group(function () {
    Route::get('/', [RecyclebinController::class, 'index'])->name('index');
    Route::get('/blog/{blog}', [RecyclebinController::class, 'blogsrestore'])->name('blogs.restore');
    Route::get('/product/{product}', [RecyclebinController::class, 'productsrestore'])->name('products.restore');
    Route::get('/project/{project}', [RecyclebinController::class, 'projectsrestore'])->name('projects.restore');
    Route::get('/blogdelete/{blog}', [RecyclebinController::class, 'blogsdelete'])->name('blogs.delete');
    Route::get('/productdelete/{product}', [RecyclebinController::class, 'productsdelete'])->name('products.delete');
    Route::get('/projectdelete/{project}', [RecyclebinController::class, 'projectsdelete'])->name('projects.delete');
});

// 👁️ Preview Activation
Route::prefix('preview')->name('preview.')->group(function () {
    Route::get('/', [PreviewController::class, 'index'])->name('index');
    Route::get('/blog/{blog}', [PreviewController::class, 'blogactivation'])->name('blog');
    Route::get('/product/{product}', [PreviewController::class, 'productactivation'])->name('product');
    Route::get('/project/{project}', [PreviewController::class, 'projectactivation'])->name('project');
});

// 💰 Product for Sale
Route::resource('sale/products', ProductForSaleController::class)
    ->except('show')
    ->names('sale.products');

// 🧾 Sales
Route::resource('sales', SalesController::class);
Route::prefix('sales/{sale}')->group(function () {
    Route::get('followups/create', [SalesController::class, 'followupsCreate'])->name('followups.create');
    Route::post('followups', [SalesController::class, 'followupsStore'])->name('followups.store');
    Route::get('final', [SalesController::class, 'finalResult'])->name('sales.final');
    Route::post('final', [SalesController::class, 'updateFinalResult'])->name('sales.final.update');
    Route::get('letter', [SalesController::class, 'letter'])->name('letter.show');
});

// 📦 Client Orders
Route::resource('client_orders', ClientOrderController::class)->only(['index', 'show', 'destroy']);

// 👥 Users & Permissions
Route::resources([
    'users'       => UserController::class,
    'permissions' => PermissionController::class,
]);

Route::prefix('users/{user}/permissions')->name('users.permissions.')->group(function () {
    Route::get('/', [UserPermissionController::class, 'editUserPermissions'])->name('edit');
    Route::post('/', [UserPermissionController::class, 'updateUserPermissions'])->name('update');
});
 
// 📅 Daily Reports Hub
Route::get('/daily-reports/hub', [DailyReportController::class, 'hub'])->name('daily-reports.hub');

// 🔍 Reports & Imports
Route::prefix('daily-concrete-sales')->name('daily-concrete-sales.')->group(function () {
    Route::get('/report', [DailyConcreteSaleController::class, 'report'])->name('report');
    Route::post('/import', [DailyConcreteSaleController::class, 'import'])->name('import');
});

// 📊 Daily Modules
Route::resources([
    'daily-personnels'          => DailyPersonnelController::class,
    'daily-foods'               => DailyFoodController::class,
    'daily-input-materials'     => DailyInputMaterialController::class,
    'daily-concrete-sales'      => DailyConcreteSaleController::class,
    'daily-machineries'         => DailyMachineryController::class,
    'daily-machinery-breakdowns'=> DailyMachineryBreakdownController::class,
]);

Route::resources( ['daily-reports'             => DailyReportController::class,]);

Route::get('/reports/monthly-user', [DailyConcreteSaleController::class, 'monthlyUserReport'])
    ->name('reports.monthly-user');

// 🧰 Helpers
Route::get('/helpers', [HelperController::class, 'index'])->name('helpers.index');
Route::resource('suppliers', SupplierController::class);

// 👤 Daily Customers + Picker
Route::resource('daily-customers', DailyCustomerController::class)
    ->except(['show']);


Route::prefix('customer-picker')->name('customer.picker.')->group(function () {
    Route::get('/', [DailyCustomerController::class, 'picker'])->name('index');
    Route::get('/search', [DailyCustomerController::class, 'search'])->name('search');
});

Route::get('/reports/yearly-report', [DailyConcreteSaleController::class, 'yearlyReport'])
    ->name('daily-concrete-sales.yearly-report');

    Route::get('/reports/weekly-concrete-sales', [DailyConcreteSaleController::class, 'weeklySalesReport'])
    ->name('weekly-concrete-sales.report');

Route::resource('tenders', TenderController::class);
Route::resource('tender-comments', TenderCommentController::class)->only(['store', 'update', 'destroy']);
Route::put('/tenders/{tender}/update-status', [TenderController::class, 'updateStatus'])
    ->name('tenders.update-status');

Route::get('machineries/report', [MachineryController::class, 'report'])
    ->name('machineries.report');

Route::get('/machineries/data-entry', [MachineryController::class, 'dataEntry'])->name('machineries.data-entry');

Route::get('tender_controles/reviewed', [TenderControleController::class, 'reviewed'])->name('tenders.reviewed');
Route::get('tender_controles/inspectors', [TenderControleController::class, 'getInspectors'])->name('tender_controles.inspectors');
Route::resource('tender_controles', TenderControleController::class)->only(['store', 'update']);
Route::get('tender_controles/{tender}', [TenderControleController::class, 'show'])->name('tender_controles.show');

// 📋 Tender Guarantees
Route::get('tender-guarantees/{tender}', [TenderGuaranteeController::class, 'show'])->name('tender-guarantees.show');
Route::put('tender-guarantees/{tender}', [TenderGuaranteeController::class, 'update'])->name('tender-guarantees.update');
Route::resource('machineries', MachineryController::class);

// 📄 Machinery Documents
Route::get('machineries-documents', [MachineryDocumentController::class, 'allMachineries'])->name('machineries.documents.all');
Route::get('machineries/{machinery}/documents', [MachineryDocumentController::class, 'index'])->name('machineries.documents.index');
Route::get('machineries/{machinery}/documents/create', [MachineryDocumentController::class, 'create'])->name('machineries.documents.create');
Route::post('machineries/{machinery}/documents', [MachineryDocumentController::class, 'store'])->name('machineries.documents.store');
Route::get('machineries/{machinery}/documents/{document}/edit', [MachineryDocumentController::class, 'edit'])->name('machineries.documents.edit');
Route::put('machineries/{machinery}/documents/{document}', [MachineryDocumentController::class, 'update'])->name('machineries.documents.update');
Route::delete('machineries/{machinery}/documents/{document}', [MachineryDocumentController::class, 'destroy'])->name('machineries.documents.destroy');

// Document Custody Records
Route::get('machineries/{machinery}/documents/{document}/custody', [MachineryDocumentController::class, 'custodyIndex'])->name('machineries.documents.custody.index');
Route::get('machineries/{machinery}/documents/{document}/custody/create', [MachineryDocumentController::class, 'custodyCreate'])->name('machineries.documents.custody.create');
Route::post('machineries/{machinery}/documents/{document}/custody', [MachineryDocumentController::class, 'custodyStore'])->name('machineries.documents.custody.store');
Route::get('machineries/{machinery}/documents/{document}/custody/{custodyRecord}/edit', [MachineryDocumentController::class, 'custodyEdit'])->name('machineries.documents.custody.edit');
Route::put('machineries/{machinery}/documents/{document}/custody/{custodyRecord}', [MachineryDocumentController::class, 'custodyUpdate'])->name('machineries.documents.custody.update');
Route::delete('machineries/{machinery}/documents/{document}/custody/{custodyRecord}', [MachineryDocumentController::class, 'custodyDestroy'])->name('machineries.documents.custody.destroy');
Route::post('machineries/{machinery}/documents/{document}/custody/{custodyRecord}/mark-returned', [MachineryDocumentController::class, 'markAsReturned'])->name('machineries.documents.custody.mark-returned');

Route::get('tenders/export/html', [TenderController::class, 'exportHtml'])
    ->name('tenders.export.html');
    
Route::get('/machineries/{machinery}/last-service', [MachineServiceController::class, 'lastService'])
    ->name('machineries.lastService');
    
Route::resource('machine-services', MachineServiceController::class);

// Show create/edit form
Route::get('{machinery}/additional-info', [MachineryAdditionalInfoController::class, 'editOrCreate'])
     ->name('additional-info.form');

// Handle form submission
Route::post('{machinery}/additional-info', [MachineryAdditionalInfoController::class, 'storeOrUpdate'])
     ->name('additional-info.save');

Route::resource('vehicle-insurances', VehicleInsuranceController::class);

Route::resource('vehicle-inspections', VehicleInspectionController::class);

Route::resource('truck-mixer-inspections', TruckMixerInspectionController::class);

Route::resource('inspection-checklist-items', InspectionChecklistItemController::class)->except(['show']);