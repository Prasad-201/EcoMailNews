<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Front\AuthorController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Author;
use App\Http\Controllers\Front;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Pages\AboutController;
use App\Http\Controllers\Pages\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\DevController;
use Illuminate\Http\Request;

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
// Route::get('/', [DevController::class, 'index'])->name('index');

Route::group(['as' => 'front.'], function () {

    Route::get('/', [FrontController::class, 'index'])->name('index');
  
    Route::resource('posts', Front\PostController::class);
    

    Route::get('/posts/categories/{params?}', [Front\CategoryController::class, 'show'])->where('params', '.*')->name('posts.categories.show');
    Route::get('/posts/{postSlug}/images/cover/credit', [ImageController::class, 'showCredit'])->name('posts.images.credit');
  
    Route::resource('authors', AuthorController::class);

    Route::middleware('auth', 'role:3')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/profile', [Front\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [Front\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [Front\ProfileController::class, 'destroy'])->name('profile.destroy');

    });

});

Route::group(['middleware' => ['auth', 'role:1']], function () {

  Route::group([
    'prefix' => 'bay', 
    'middleware' => 'admin', 
    'as' => 'admin.'
  ], function () {

    Route::get('/', [DashboardController::class, 'index'])->name('index');

    Route::group(['prefix' => 'categories', 'as' => 'categories.'], function () {

      Route::get('/', [Admin\CategoryController::class, 'index'])->name('index');
      Route::post('/', [Admin\CategoryController::class, 'store'])->name('store');
      Route::get('/{category}', [Admin\CategoryController::class, 'edit'])->name('edit');
      Route::put('/{category}', [Admin\CategoryController::class, 'update'])->name('update');
      Route::delete('/', [Admin\CategoryController::class, 'destroy'])->name('destroy');
      Route::post('/order', [Admin\CategoryController::class, 'storeOrder'])->name('order.store');

    });

    Route::group(['prefix' => 'pages', 'as' => 'pages.'], function () {

      Route::get('/', [PageController::class, 'index'])->name('index');

      Route::group([
        'prefix' => 'manage',
        'as' => 'manage.',
      ], function () {

        Route::group([
          'prefix' => 'home',
          'as' => 'home.',
        ], function () {

          Route::get('/', [HomeController::class, 'index'])->name('index');
          Route::put('/', [HomeController::class, 'update'])->name('update');

        });

        Route::group([
          'prefix' => 'about',
          'as' => 'about.',
        ], function () {

          Route::get('/', [AboutController::class, 'index'])->name('index');
          Route::put('/', [AboutController::class, 'update'])->name('update');

        });

      });

    });

    Route::post('/images', [ImageController::class, 'store'])->name('images.store');

    Route::resource('posts', Admin\PostController::class);
    Route::post('/posts/updateStatus', [Admin\PostController::class, 'updateStatus'])->name('posts.updateStatus');

    Route::resource('users', Admin\UserController::class);

    Route::resource('profile', Admin\ProfileController::class);

    Route::group(['prefix' => 'stock-prices', 'as' => 'stock-prices.'], function () {

      Route::get('/', [Admin\StockPriceController::class, 'fetch'])->name('fetch');
    });

  });

});

Route::group(['middleware' => ['auth', 'role:2']], function () {

  Route::group(['prefix' => 'author-dashboard', 'as' => 'author.'], function () {

    Route::get('/', [Author\DashboardController::class, 'index'])->name('index');

    Route::post('/images', [ImageController::class, 'store'])->name('images.store');

    Route::resource('posts', Author\PostController::class);

    Route::resource('profile', Author\ProfileController::class);

  });

});

require __DIR__.'/auth.php';