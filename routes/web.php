<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\aboutcontroller;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\tentangcontroller;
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
    return view('welcome');
});

Route::get('/hello-world', function () {
    return '<h1>Hello, World!<h1>';
});

Route::get('/penjumlahan', function () {
    $a = 10;
    $b = 20;
    $c = $a + $b;
    return "Hasil dari penjumlahan $a + $b adalah $c";
});

route::get('/informasi-diri', function () {
    $nama = "Raffi";
    $alamat = "Jl. Merdeka No. 123, Surabaya";
    $nomor = '081234567890';
    return "Nama saya adalah $nama.<br> saya tinggal di $alamat.<br>
     dan saya memiliki nomor telepon $nomor.";
});

route::get('/home', [HomeController::class, 'index']);
route::get('/about', [aboutcontroller::class, 'index']);
Route::get('/halaman', [HalamanController::class, 'index']);

use App\Http\Controllers\StudiController; // Pastikan di-import di atas

Route::get('/program-studi', [StudiController::class, 'index']);
use App\Http\Controllers\BiayaController; // <-- WAJIB ADA INI

Route::get('/biaya', [BiayaController::class, 'index']);
Route::get('/tentang', [tentangcontroller::class, 'index']);

