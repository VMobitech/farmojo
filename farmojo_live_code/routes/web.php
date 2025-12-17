<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutusController;
use App\Http\Controllers\Frontend\AgriEventsController;
use App\Http\Controllers\Frontend\AgriExportController;
use App\Http\Controllers\Frontend\AgriGuideController;
use App\Http\Controllers\Frontend\AgriNewsController;
use App\Http\Controllers\Frontend\CategoriesController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\ContactUsController;
use App\Http\Controllers\Frontend\CropEssentialsController;
use App\Http\Controllers\Frontend\MarketPriceController;
use App\Http\Controllers\Frontend\ServicesController;
use App\Http\Controllers\Frontend\TradeHubController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\PrivacyPolicyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'])->name('/');
Route::get('/about-us', [AboutusController::class, 'index'])->name('about.us');
Route::get('/agri-events', [AgriEventsController::class, 'index'])->name('agri.events');
Route::get('/agri-export', [AgriExportController::class, 'index'])->name('agri.export');
Route::post('/agri-export', [AgriExportController::class, 'store'])->name('agri.submit');
Route::get('/agri-guide', [AgriGuideController::class, 'index'])->name('agri.guide');
Route::get('/agri-news', [AgriNewsController::class, 'index'])->name('agri.news');
Route::get('/categories', [CategoriesController::class, 'index'])->name('categories'); 
Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::get('/contact-us', [ContactUsController::class, 'index'])->name('contact.us');
Route::post('/contact-us', [ContactUsController::class, 'store'])->name('contact.submit');
Route::get('/crop-essentials', [CropEssentialsController::class, 'index'])->name('crop.essentials');
Route::get('/market-price', [MarketPriceController::class, 'index'])->name('market.price');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/trade-hub', [TradeHubController::class, 'index'])->name('trade.hub');
Route::get('/post', [PostController::class, 'show'])->name('post.show');
Route::get('/privacy-policy', [PrivacyPolicyController::class, 'index'])->name('privacy.policy');
