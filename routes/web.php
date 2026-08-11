<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RuPageController;
use App\Http\Controllers\ExpiredDomainsController;

use App\Http\Middleware\RedirectTrailingSlash;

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

Route::middleware([RedirectTrailingSlash::class])->group(function () {
    Auth::routes(
        [
            'register' => false,
            'reset' => false,
            'verify' => false,
        ]
    );

    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        Route::get('/', function () {
            return redirect()->to('/admin/home');
        });

        Route::get('/home', [AdminController::class, 'index'])->name('home');
        Route::resource('post', PostController::class);
        Route::resource('page', AdminPageController::class);
        Route::resource('image', ImageController::class);
    });

    
    Route::get('/', [PageController::class, 'homepage']);
    Route::get('/expireddomains', [PageController::class, 'expiredDomains'])->name('expired-domains');
    Route::get('/contact', [PageController::class, 'Contact']);
    Route::get('/articles', [PageController::class, 'articles']);

    Route::group(['prefix' => 'ru'], function () {
        Route::get('/', [RuPageController::class, 'homepage']);
        Route::get('/expireddomains', [RuPageController::class, 'expiredDomains']);
        Route::get('/contact', [RuPageController::class, 'Contact']);
        Route::get('/articles', [RuPageController::class, 'articles']);
        Route::get('/{slug}', [RuPageController::class, 'page']);
    });
    
    Route::get('/sitemap.xml', [PageController::class, 'sitemapGeneral']);

    Route::get('/{slug}', [PageController::class, 'page']);
});
