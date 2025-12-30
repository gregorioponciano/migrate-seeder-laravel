<?php

use App\Http\Controllers\Auth\ShowLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShowLoginController::class, 'showLogin'])->name('login.show'); 
