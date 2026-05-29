<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Why_choose_usController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\MissionVisionController;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\CapabilityController;
use App\Http\Controllers\GlobalController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\ApplicationCategoryController;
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

Route::get('/', function () {
    return view('Frontend.index');
});

Route::get('/',[MainController::class, 'index'])->name('index');
Route::get('/abouts',[MainController::class, 'about'])->name('about');
Route::get('/products',[MainController::class, 'product'])->name('products');
Route::get('/services',[MainController::class, 'services'])->name('services');
Route::get('/blog',[MainController::class, 'blog'])->name('blog');
Route::get('/blogdetails/{slug}',[MainController::class, 'blogdetails'])->name('blogdetails');
Route::get('/contact',[MainController::class, 'contact'])->name('contact');
Route::get('/productdetails/{slug}',[MainController::class, 'productdetails'])->name('productdetails');
Route::get('/capabilities',[MainController::class, 'capabilities'])->name('capabilities');
Route::get('/blogdeatils',[MainController::class, 'blogdetails'])->name('blogdetails');
Route::get('/productsingle/{slug}',[MainController::class, 'productsingle'])->name('productsingle');
Route::post('/inquiry_store',[App\Http\Controllers\MainController::class,'inquiry_store'])->name('inquiry_store');
// Modal form route
Route::post('/catalogue_inquiry_store', [App\Http\Controllers\MainController::class, 'catalogueInquiryStore'])->name('catalogue_inquiry_store');





Auth::routes();
Route::middleware(['auth:sanctum', 'verified'])->get('/home',[App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['middleware' => 'auth'], function() {


    

Route::get('/inquiry',[MainController::class, 'inquiry'])->name('inquiry');
Route::delete('/inquiry/{id}', [MainController::class, 'inquirydestroy'])->name('inquirydestroy');

Route::resource('features', FeatureController::class);
Route::resource('/user', UserController::class);
Route::resource('/banner',BannerController::class);
Route::resource('/about',AboutController::class);
Route::resource('/category',CategoryController::class);
Route::resource('/wcs',Why_choose_usController::class);
Route::resource('/application',ApplicationController::class);
Route::resource('/Blog',BlogController::class);
Route::resource('/Clients',ClientController::class);
Route::resource('/testimonials',TestimonialController::class);
Route::resource('/MissionVision',MissionVisionController::class);
Route::resource('/header',HeaderController::class);
Route::resource('/footer',FooterController::class);
Route::resource('/menu',MenuController::class);
Route::resource('/product',ProductController::class);
Route::resource('/counter',CounterController::class);
Route::resource('/capability',CapabilityController::class);
Route::resource('/global',GlobalController::class);

Route::get('/country-coordinates', [GlobalController::class, 'getCountryCoordinates'])->name('country.coordinates');

Route::get('/staticseo', [Maincontroller::class, 'staticseo'])->name('staticseo');
Route::post('/updatestatic', [Maincontroller::class, 'updatestatic'])->name('updatestatic');
Route::get('/show1', [App\Http\Controllers\CategoryController::class, 'show1'])->name('show1');
Route::post('/update1', [App\Http\Controllers\CategoryController::class, 'update1'])->name('update1');
Route::get('/show2', [App\Http\Controllers\ApplicationController::class, 'show2'])->name('show2');
Route::post('/update2', [App\Http\Controllers\ApplicationController::class, 'update2'])->name('update2');
Route::get('/show3', [App\Http\Controllers\Why_choose_usController::class, 'show3'])->name('show3');
Route::post('/update3', [App\Http\Controllers\Why_choose_usController::class, 'update3'])->name('update3');
Route::get('/show4', [App\Http\Controllers\TestimonialController::class, 'show4'])->name('show4');
Route::post('/update4', [App\Http\Controllers\TestimonialController::class, 'update4'])->name('update4');
Route::get('/show5', [App\Http\Controllers\BlogController::class, 'show5'])->name('show5');
Route::post('/update5', [App\Http\Controllers\BlogController::class, 'update5'])->name('update5');

Route::get('/show13', [App\Http\Controllers\ClientController::class, 'show13'])->name('show13');
Route::post('/updatetitle8', [App\Http\Controllers\ClientController::class, 'updatetitle8'])->name('updatetitle8');

Route::resource('application-category', ApplicationCategoryController::class);

Route::get('category/{id}/specifications', [CategoryController::class, 'manageSpecifications'])->name('category.specifications');
Route::post('category/{id}/specifications', [CategoryController::class, 'storeSpecification'])->name('category.specifications.store');
Route::post('specifications/{id}/update', [CategoryController::class, 'updateSpecification'])->name('specifications.update');
Route::delete('specifications/{id}', [CategoryController::class, 'deleteSpecification'])->name('specifications.delete');

});