<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ClientOrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\RecruitmentController;
use App\Support\PublicSite;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index'])->name('site.home');
Route::get('/about', [AboutController::class, 'index'])->name('site.about');
Route::get('/concrete', function () {
    SEOTools::setTitle(PublicSite::title(__('site.concrete.heading')));

    return view('concrete');
})->name('concrete');
Route::get('/projects', [ProjectsController::class, 'index'])->name('site.projects');
Route::get('/projects/{project}', [ProjectsController::class, 'details'])->name('site.project');
Route::get('/blogs', [BlogController::class, 'index'])->name('site.blogs');
Route::get('/blogs/{blog}', [BlogController::class, 'details'])->name('site.blog');
Route::get('/contact', [ContactController::class, 'index'])->name('site.contact');

Route::get('/products', [ProductsController::class, 'index'])->name('product');
Route::get('/category/{category}', [ProductsController::class, 'category'])->name('productcategory');
Route::get('/products/{product}', [ProductsController::class, 'details'])->name('productdetail');

Route::resource('recruitment', RecruitmentController::class)->names(['index' => 'site.recruitment']);
Route::resource('client_orders', ClientOrderController::class)->only(['create', 'store']);
