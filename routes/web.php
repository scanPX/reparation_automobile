<?php

use Illuminate\Support\Facades\Route;

use App\Http\Livewire\Accueil;
use App\Http\Livewire\About;
use App\Http\Livewire\Avis;
use App\Http\Livewire\Footer;
use App\Http\Livewire\Header;
use App\Http\Livewire\RendezVous;
use App\Http\Livewire\Services;
use App\Http\Livewire\WhyUs;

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

Route::get('/about', function () { return view('about_y');})->name('about');
Route::get('/avis', function () { return view('avis_y');})->name('avis');
Route::get('/rendez_vous', function () { return view('rendezVous_y');})->name('rendez_vous');
Route::get('/services', function () { return view('services_y');})->name('services');
Route::get('/why_us', function () { return view('whyUs_y');})->name('why_us');
Route::get('/', function () { return view('accueil_y');})->name('accueil');

Auth::routes();

// Route::get('/', [App\Http\Controllers\CookieController::class, 'setCookie']);

// Route::get('/about',About::class)->name('about');


// Route::get('/', [App\Http\Controllers\CookieController::class, 'setCookie']);
// Route::get('/', [App\Http\Controllers\CookieController::class, 'setCookie']);
// Route::get('/', [App\Http\Controllers\CookieController::class, 'setCookie']);
// Route::get('/', [App\Http\Controllers\CookieController::class, 'setCookie']);
// Route::get('/', [App\Http\Controllers\CookieController::class, 'setCookie']);

