<?php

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

// Route::get('/', function () {
//     return view('welcome');
// });


Route::group(['middleware' => ['guest']], function () {
    Route::get('/login', 'AuthController@login')->name('login');
    Route::post('/ceklogin', 'AuthController@ceklogin');
});

Route::group(['middleware' => ['auth']], function () {
    
    Route::get('/home', 'PageController@home');
    Route::get('/produk', 'PageController@produk');
    Route::get('/produk/addproduk', 'PageController@produkaddform');
    Route::post('/produk/adddataproduk', 'PageController@adddataproduk');
    Route::get('/produk/editproduk/{id}', 'PageController@produkeditform');
    Route::put('/produk/saveDataProduk/{id}', 'PageController@updateproduk');
    Route::get('/produk/deleteproduk/{id}', 'PageController@deleteproduk');
    Route::get('/kategori', 'PageController@kategori');

    Route::get('/users', 'PageController@users');
    Route::get('/users/addform', 'PageController@usersaddform');
    Route::post('/users/savedata', 'PageController@userssavedata');
    Route::get('/users/deleteuser/{id}', 'PageController@deleteuser');

    Route::get('/logout', 'AuthController@logout');
    
    Route::get('/changePass','PageController@changePass');
    Route::post('/changePass/update','PageController@updatePass');
});


Route::get('/search', 'VisitController@search');
Route::get('/', 'VisitController@searchatk');