<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\API\AuthenticationController;


Route::apiResource('products', ProductController::class);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::post('/register', [AuthenticationController::class, 'register']);

Route::post('/login', [AuthenticationController::class, 'login']);
// Route::group(['namesapce'=> 'App\Http\Controller\API'],function() {
//     Route::post('register','AuthenticationController@register')->name('register');
//     Route::post('login','AuthenticationController@login')->name('login');
//     //
//     Route::middle('auth:sanctum')->group(function () {
//     Route::post('get-user','AuthenticationController@userInfo')->name('get-user');
//     Route::post('logout','AuthenticationController@logOut')->name('logout');
//     });
// });

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
});
