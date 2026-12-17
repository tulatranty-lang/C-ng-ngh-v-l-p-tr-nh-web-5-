<?php

use Illuminate\Support\Facades\Route;

// Frontend

// Trang chủ
Route::get('/', 'App\Http\Controllers\HomeController@index')
    ->name('home');

Route::get('/trang-chu', 'App\Http\Controllers\HomeController@index');

// Trang sản phẩm
Route::get('/sanpham', 'App\Http\Controllers\ProductController@hamsp')
    ->name('product');

// Trang tin tức
Route::get('/bantin', 'App\Http\Controllers\HomeController@hamtin')
    ->name('news');

// Trang giới thiệu (tạm dùng cho menu Contact)
Route::get('/gioithieu', function () {
    return view('about');
})->name('contact');

// Đường dẫn trang chủ cũ
Route::get('/trangchu', 'App\Http\Controllers\HomeController@index');

//backend
Route::get('/admin','App\Http\Controllers\AdminController@index') ->name('admin.login');

Route::get('/dashboard','App\Http\Controllers\AdminController@show_dashboard')->name('admin.dashboard');

Route::post('/admin-dashboard','App\Http\Controllers\AdminController@dashboard');
Route::get('/logout','App\Http\Controllers\AdminController@logout')->name('admin.logout');

//Category Product
Route::get('/add-category-product','App\Http\Controllers\CategoryProduct@add_category_product');
Route::get('/all-category-product','App\Http\Controllers\CategoryProduct@all_category_product');
Route::post('/save-category-product','App\Http\Controllers\CategoryProduct@save_category_product');
Route::get('/unactive-category-product/{category_product_id}','App\Http\Controllers\CategoryProduct@unactive_category_product');
Route::get('/active-category-product/{category_product_id}','App\Http\Controllers\CategoryProduct@active_category_product');

//Brand Product
Route::get('/add-brand-product','App\Http\Controllers\BrandProduct@add_brand_product');
Route::get('/all-brand-product','App\Http\Controllers\BrandProduct@all_brand_product');
Route::post('/save-brand-product','App\Http\Controllers\BrandProduct@save_brand_product');
Route::get('/unactive-brand-product/{brand_product_id}','App\Http\Controllers\BrandProduct@unactive_brand_product');
Route::get('/active-brand-product/{brand_product_id}','App\Http\Controllers\BrandProduct@active_brand_product');
Route::get('/edit-brand-product/{brand_product_id}','App\Http\Controllers\BrandProduct@edit_brand_product');
Route::post('/update-brand-product/{brand_product_id}','App\Http\Controllers\BrandProduct@update_brand_product');
Route::post('/delete-brand-product/{brand_product_id}','App\Http\Controllers\BrandProduct@delete_brand_product');

