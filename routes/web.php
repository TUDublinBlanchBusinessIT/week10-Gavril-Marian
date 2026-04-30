<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/calendar/display', 'App\Http\Controllers\CalendarController@display')
    ->name('calendar.display');

Route::get('/calendar/json', 'App\Http\Controllers\CalendarController@json')
    ->name('calendar.json');

Route::post('/bookings/store', 'App\Http\Controllers\BookingController@store')
    ->name('bookings.store');