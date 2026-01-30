<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return redirect()->route('contacts.index'); // Redirect to contacts as home
});

Route::resource('groups', GroupController::class);
Route::resource('contacts', ContactController::class);

Route::get('/home', function () {
    return view('index');
});
