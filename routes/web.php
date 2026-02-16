<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;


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
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/projects', function () {
    return view('projects');
});

Route::get('/skills', function () {
    return view('skills');
});

Route::get('/contact', function () {
    return view('contact');
});
// GET → تعرض الصفحة
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

// POST → تبعت الفورم
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');


Route::get('/projects',[ProjectController::class,'index']);
Route::get('/admin/add',[ProjectController::class,'create']);
Route::post('/admin/add',[ProjectController::class,'store']);