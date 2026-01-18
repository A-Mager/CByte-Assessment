<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SharedPasswordController;

Route::get('/', function () {
    return view('index');
});

Route::get('/{link_key}', [SharedPasswordController::class, 'show']);

Route::post('/', [SharedPasswordController::class, 'store']);
   
