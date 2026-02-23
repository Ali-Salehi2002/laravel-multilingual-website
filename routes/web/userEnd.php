<?php

use App\Http\Controllers\ClientOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ExporterController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [IndexController::class , 'index']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/../auth.php';

Route::get('/about' , [AboutController::class , 'index']);

Route::view('/concrete', 'concrete')->name('concrete');

Route::get('/projects' , [ProjectsController::class , 'index']);
Route::get('/projects/{project}' , [ProjectsController::class , 'details']);

Route::get('/blogs' , [BlogController::class , 'index']);
Route::get('/blogs/{blog}' , [BlogController::class , 'details']);

Route::get('/contact' , [ContactController::class , 'index']);

Route::get('/products' , [ProductsController::class , 'index'])->name('product');
Route::get('/category/{category}' , [ProductsController::class , 'category'])->name('productcategory');
Route::get('/products/{product}' , [ProductsController::class , 'details'])->name('productdetail');

Route::resource('recruitment', RecruitmentController::class);

Route::group(['middleware' => ['auth']], function() {
    Route::get('/logout', [LogoutController::class , 'perform'])->name('logout.perform');
 });

Route::group(['middleware' => ['auth.admin']], function() {
    Route::get('/export', [ExporterController::class, 'export']);
});

Route::resource('client_orders', ClientOrderController::class)->only(['create', 'store']);