<?php
use App\Http\Controllers\stockConstroller;
use App\Http\Controllers\stockInConstroller;
use App\Http\Controllers\stockOutConstroller;
use App\Http\Controllers\stockAuthConstroller;

//==============AUTH SECTION==============
Route::post('/signup',[AuthController::class, 'signup']);
Route::post('/login',[AuthController::class, 'login']);
//================stock section =======

Route::get('/stocks',[stockController::class, 'index']);
Route::post('/stocks',[stockController::class, 'store']);
Route::put('/stocsk/{$id}',[stockController::class, 'update']);
Route::get('/stocks/{$id}',[stockController::class, 'destroy']);

//=============stockin section ============
Route::post('/stockin',[stockInController::class, 'store']);


//===========stockout section====
Route::post('/stockout',[stockOutController::class, 'store']);

?>