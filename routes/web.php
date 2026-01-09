<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampleController;// 該当コントローラーを使えるように指定
use App\Http\Controllers\ContactController;

Route::get('/', [SampleController::class, 'index']);

Route::get('/sample', [SampleController::class, 'sample']);

Route::get('/sample1', [SampleController::class, 'sample1']);
Route::get('/sample2', [SampleController::class, 'sample2']);
Route::get('/sample3', [SampleController::class, 'sample3']);

// 名前をつけると、指定が簡単。URLが変わっても、名前でいける
Route::get('/contact', [ContactController::class, 'contact'])->name('contact.contact');

Route::post('/contact/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');

Route::post('/contact/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

