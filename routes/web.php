<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileCont;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::controller(PostController::class)->group(function(){
    Route::get('showuser','showUser');
    Route::get('fawfaw','EditUser');
});
//////////////////////////////
Route::resource('user',UserController::class);
////////////////except
Route::resource('user2',UserController::class)->except(['create']);
/////////////////only
Route::resource('user3',UserController::class)->only(['index']);
///////////// Invoke
Route::get('user4',ProfileCont::class);