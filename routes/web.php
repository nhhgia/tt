<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\branchs;
use App\Http\Controllers\facilities;
use App\Http\Controllers\devices;
use App\Http\Controllers\classroom;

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

Route::get('/', [branchs::class, 'get']);
Route::get('/facilities', [facilities::class, 'get'])->name('facility.index');

Route::get('/devices', [devices::class, 'index'])->name('devices.index');
Route::post('/devices/add', [devices::class, 'add'])->name('devices.add');
Route::post('/devices/edit', [devices::class, 'edit'])->name('devices.edit');
Route::get('/room', [classroom::class, 'index'])->name('room.index');
