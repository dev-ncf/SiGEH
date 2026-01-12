<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.index');
});
Route::get('/triagem.lista', function () {
    return view('admin.triagem.lista');
})->name('triagem.lista');

