<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/about-us', function () {
    return view('pages.about-us');
})->name('about-us');

Route::get('/our-services', function () {
    return view('pages.our-services');
})->name('our-services');

Route::get('/balance-body-mind', function () {
    return view('pages.balance-body-mind');
})->name('balance-body-mind');

Route::get('/personalized-nutrition', function () {
    return view('pages.personalized-nutrition');
})->name('personalized-nutrition');

Route::get('/fitness-performance', function () {
    return view('pages.fitness-performance');
})->name('fitness-performance');

Route::get('/healthy-daily-life', function () {
    return view('pages.healthy-daily-life');
})->name('healthy-daily-life');

Route::get('/support-motivation', function () {
    return view('pages.support-motivation');
})->name('support-motivation');

Route::get('/weight-loss-programs', function () {
    return view('pages.weight-loss-programs');
})->name('weight-loss-programs');

Route::get('/success-story', function () {
    return view('pages.success-story');
})->name('success-story');

Route::get('/seminar-schedule', function () {
    return view('pages.seminar-schedule');
})->name('seminar-schedule');

Route::get('/our-portfolio', function () {
    return view('pages.our-portfolio');
})->name('our-portfolio');

Route::get('/meal-plans', function () {
    return view('pages.meal-plans');
})->name('meal-plans');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/appointment', [AppointmentController::class, 'create'])->name('appointment');
Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.submit');

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');
