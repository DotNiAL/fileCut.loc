<?php

use App\Http\Controllers\SmallFileTxtController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('main.welcome');});
Route::post('/upload', [SmallFileTxtController::class, 'upload'])->name('file.upload');