<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\ExporterController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\SetPublicLocale;
use Illuminate\Support\Facades\Route;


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

Route::group([], __DIR__.'/public.php');

Route::prefix('en')
    ->name('en.')
    ->middleware(SetPublicLocale::class)
    ->group(__DIR__.'/public.php');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/../auth.php';

Route::group(['middleware' => ['auth']], function() {
    Route::get('/logout', [LogoutController::class , 'perform'])->name('logout.perform');
 });

Route::group(['middleware' => ['auth.admin']], function() {
    Route::get('/export', [ExporterController::class, 'export']);
});
