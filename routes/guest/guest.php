<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\Home\HomeController;


Route::get('/home', [HomeController::class, 'home'])->name('home');