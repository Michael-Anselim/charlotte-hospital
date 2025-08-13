<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/news', function () {
    return view('pages.news');
})->name('news');

Route::get('/internships', function () {
    return view('pages.internships');
})->name('internships');

Route::get('/donate', function () {
    return view('pages.donate');
})->name('donate');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
