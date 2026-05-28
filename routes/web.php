<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contact', function () {
    return "Muznah Adil";
});

Route::get('about', function () {
    return 'Laravel makes it easy to develop websites!';
});

Route::get('/uid/{userId}', function ($userId) {
    return "User ID: $userId";
})-> where('userId', '[0-9]+');

Route::get('/users/{fullName?}', function ($fullName = 'Batman') {
    return "Name: $fullName";
})-> where('fullName', '[A-Za-z]+')->name('users.show');

Route::get('test', function () {
    return route('users.show', ["batman"]);
});

Route::group(['as'=>'user.', 'prefix'=>'users'], function () {
    Route::get('{userId}', function ($userId) {
        return "User ID: $userId";
    })->name('show');
    Route::get('link/{fullName}', function ($fullName) {
        return "Name: $fullName";
    })->name('show2');
});

// Part B
Route::get('aboutme', function () {
    $name = ['fullName' => 'Muznah Adil'];
    return view('pages.about', $name);
});

Route::get('thingsiknow', function () {
    $items = ['PHP', 'JavaScript', 'Python', 'Java', 'HTML/CSS'];
    return view('pages.langs', compact('items'));
});

Route::get('contact', function () {
    return view('pages.contact', ['email' => 'muznahadil.2005@gmail.com']);
});
