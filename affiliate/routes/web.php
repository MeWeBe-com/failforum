<?php

use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TrendingKeywordsController;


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

Route::get('/', function () {
    return view('auth.login'); 
});

Auth::routes();

Route::get('/AddNewArticle/{id?}', [Controller::class, 'AddNewArticle'])->name('AddNewArticle');
Route::get('/AddNewComment/', [Controller::class, 'AddNewComment'])->name('AddNewComment');
Route::get('/AddNewArticleAffiliate/{id?}', [Controller::class, 'AddNewArticleAffiliate'])->name('AddNewArticleAffiliate');

Route::group(['middleware' => ['auth']], function () {

Route::view('/home', 'dashboard')->name('dashboard');
Route::view('/dashboard', 'dashboard')->name('dashboard');

Route::get('/Users', [UserController::class, 'index'])->name('Users');
Route::get('/CreateUser/{id?}', [UserController::class, 'CreateUser'])->name('CreateUser');

Route::get('/Keywords', [TrendingKeywordsController::class, 'index'])->name('Keywords');
Route::get('/CreateKeyword/{id?}', [TrendingKeywordsController::class, 'CreateKeyword'])->name('CreateKeyword');
Route::post('/StoreKeyword', [TrendingKeywordsController::class, 'StoreKeyword'])->name('StoreKeyword');

Route::get('/Articles', [ArticlesController::class, 'index'])->name('Articles');
Route::get('/CreateArticle/{id?}', [ArticlesController::class, 'CreateArticle'])->name('CreateArticle');
Route::post('/StoreArticle', [ArticlesController::class, 'StoreArticle'])->name('StoreArticle');

Route::get('/DeleteKeyword/{id}', [TrendingKeywordsController::class, 'DeleteKeyword'])->name('DeleteKeyword');

Route::get('/ViewArticle/{id?}', [ArticlesController::class, 'ViewArticle'])->name('ViewArticle');

Route::get('/logout', [UserController::class, 'logout'])->name('logout');

});


