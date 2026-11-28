<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/materi', function () {
    return view('materi');
});
Route::get('/alquran', function () {
    return view('alquran');
});
Route::get('/hadits', function () {
    return view('hadits');
});
Route::get('/cyber', function () { return view('cyber'); });
Route::get('/hacking', function () { return view('hacking'); });
Route::get('/linux', function () { return view('linux'); });
Route::get('/quiz', function () { return view('quiz'); });
Route::get('/terminal', function () { return view('terminal'); });
