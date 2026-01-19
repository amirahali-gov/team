<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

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


/* User */

Route::get('/','App\Http\Controllers\IndexController@index')->name('user.index');
Route::get('/employees','App\Http\Controllers\IndexController@show')->name('user.employees');
Route::post('/results','App\Http\Controllers\IndexController@search');
Route::get('/department','App\Http\Controllers\IndexController@department')->name('user.department');


/* Admin */

Route::get('/admin','App\Http\Controllers\AdminController@index')->name('login');
Route::post('/admin','App\Http\Controllers\AdminController@login');

Route::prefix('admin')->middleware('auth.user')->group(function () {
    Route::get('/update', 'App\Http\Controllers\AdminController@update')->name('update');
    Route::post('/update-user', 'App\Http\Controllers\AdminController@sendEmail')->name('update.user');
    Route::get('/review/{token}', 'App\Http\Controllers\AdminController@review')->name('update.review');
    Route::post('/response', 'App\Http\Controllers\AdminController@reviewResponse')->name('update.response');

    Route::group(['middleware' => 'super.admin'], function () {
        Route::get('/employees','App\Http\Controllers\AdminController@show')->name('employees');
        Route::post('/employees/results','App\Http\Controllers\AdminController@search');
        Route::post('/employees/{sortBy}','App\Http\Controllers\AdminController@sort')->name('sort');
        Route::get('/employees/import','App\Http\Controllers\AdminController@import')->name('import');
        Route::post('/employees/export','App\Http\Controllers\AdminController@export')->name('export');
        Route::get('/logout','App\Http\Controllers\AdminController@logout')->name('logout');
        Route::get('/test', 'App\Http\Controllers\AdminController@testAdmin')->name('test');

        Route::prefix('pbx')->group(function () {
            Route::get('/','App\Http\Controllers\PBXController@pbx')->name('pbx');
            Route::post('/','App\Http\Controllers\PBXController@createPin')->name('new.pin');
            Route::post('/results','App\Http\Controllers\PBXController@pbxSearch')->name('pbx.search');
            Route::get('/disable/{id}','App\Http\Controllers\PBXController@disable')->name('pbx.disable');
        });
    });


    Route::get('/401','App\Http\Controllers\PBXController@unauthorizedAccess')->name('401-Error');
});
