<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('index');
});
Route::get('/us', function () {
    return view('pages.who-we-are');
})->name('who-we-are');
Route::get('/leaders', function () {
    return view('pages.our-management');
})->name('our-leaders');
Route::get('/cihas', function () {
    return view('pages.cihas');
})->name('cihas');
Route::get('/services', function () {
    return view('pages.opd-ipd');
})->name('opd-ipd');
Route::get('/clinics', function () {
    return view('pages.clinics');
})->name('clinics');

Route::get('/specialist', function () {
    return view('pages.specialist-clinics');
})->name('specialist-clinics');

Route::get('/news', [PostController::class, 'showInWeb'])->name('news');

Route::get('/internships', function () {
    return view('pages.internships');
})->name('internships');

Route::get('/donate', function () {
    return view('pages.donate');
})->name('donate');

Route::get('/contact', [MailController::class, 'show'])->name('contact');
Route::post('/contact', [MailController::class, 'send'])->name('contact.send');

Route::get('/admin',[PostController:: class, 'show'])->name('admin');

Route::get('/add', function () {
    return view('pages.add-news');
})->name('add-news');

Route::post('/add', [PostController:: class, 'store'])->name('add-post');

Route::get('/{post}/edit', [PostController:: class, 'edit'])->name('edit-news');

Route::patch('/update/{post}', [PostController:: class, 'update'])->name('update-news');

//Route Group for Uploading and News
Route::group(['middleware' => 'auth'], function(){
    Route::get('/admin', [PostController::class, 'show'])->name('admin');
    Route::get('/add', function () {
        return view('pages.add-news');
    })->name('add-news');
    Route::post('/add', [PostController::class, 'store'])->name('add-post');
    Route::get('/{post}/edit', [PostController::class, 'edit'])->name('edit-news');
    Route::put('/update/{post}', [PostController::class, 'update'])->name('update-news');
    Route::delete('/delete/{post}', [PostController::class, 'destroy'])->name('delete-news');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});



Route::get('/login', function(){
    return view('pages.login');
});
Route::post('/login', [UserController::class, 'login'])->name('login');
