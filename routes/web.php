<?php
use App\Http\Controllers\MainController as M;
use Illuminate\Support\Facades\Route;

Route::view('/', 'login');
Route::post('/login', [M::class, 'login']);
Route::get('/logout', [M::class, 'logout']);

Route::middleware('role')->group(function () {
    Route::get('/home', [M::class, 'home']);
    Route::get('/{table}', [M::class, 'list'])->whereIn('table', ['equipment', 'requests']);
    Route::view('/password', 'password');
    Route::post('/password', [M::class, 'password']);
});

Route::post('/equipment', [M::class, 'register'])->middleware('role:logistic');
Route::post('/requests', [M::class, 'request'])->middleware('role:coordinator');
Route::post('/decide/{id}/{status}', [M::class, 'decide'])->middleware('role:hod');
