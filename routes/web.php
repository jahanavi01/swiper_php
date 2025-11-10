<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwipeController;

Route::get('/', [SwipeController::class,'index']);
