<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BE_Couriers;


Route::post('dashboard', [BE_Couriers::class, 'index']);
Route::post('create', [BE_Couriers::class, 'createData']);
Route::post('update', [BE_Couriers::class, 'updateData']);
Route::post('delete', [BE_Couriers::class, 'deleteData']);
