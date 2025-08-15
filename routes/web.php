<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController ::class,'home']);

Route::get('/about', [\App\Http\Controllers\HomeController ::class,'about']);

Route::get('/Artikel/berita', [\App\Http\Controllers\HomeController ::class,'Artikel_berita']);

Route::get('/user',  [\App\Http\Controllers\HomeController ::class,'user']);

Route::get('/product/{id}',  [\App\Http\Controllers\HomeController ::class,'home']);



Route::get('/about', function () {
    return view('about');
});

Route::get('/Artikel/berita', function () {
    return view('Artikel.berita');
});

Route::get('/user', function () {
    return "Halaman User | GET" ;
});

Route::get('/product/{id}', function ($id) {
    return "Halaman Product:" . $id;
});

Route::get('/product/{id}/ item/{item}', function ($id, $item) {
    return "Halaman Product:" . $id . "Item :" . $item;
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController:: class, 'index'])->name('home');

Route::get('/siswa1', [App\Http\Controllers\Siswa1Controller:: class, 'index'])->name('siswa1.index');
Route::get('/siswa1/create', [\App\Http\Controllers\Siswa1Controller:: class, 'create'])->name('siswa1.create');
Route::post('/siswa1', [\App\Http\Controllers\Siswa1Controller:: class, 'store'])->name('siswa1.store');
Route ::get('/siswa1/{id}', [\App\Http\Controllers\Siswa1Controller::class, 'show'])->name('siswa1.show');
Route::get('/siswa1/{id}/edit', [\App\Http\Controllers\Siswa1Controller::class, 'edit'])->name('siswa1.edit');
Route::put('/siswa1/{id}', [\App\Http\Controllers\Siswa1Controller::class, 'update'])->name('siswa1.update');
Route::delete('/siswa1/{id}', [\App\Http\Controllers\Siswa1Controller::class, 'destroy'])->name('siswa1.destroy');

Route::resource('/category', \App\Http\Controllers\CategoryController::class);
Route::resource('/articles', \App\Http\Controllers\ArticleController::class);
Route::resource('/mobil', \App\Http\Controllers\MobilController::class);
Route::resource('/suppliers', \App\Http\Controllers\SuppliersController::class);
Route::resource('/products', \App\Http\Controllers\ProductsController::class);
Route::resource('/customers', \App\Http\Controllers\CustomersController::class);







 
