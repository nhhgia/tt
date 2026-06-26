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

Route::get('/categories', [App\Http\Controllers\categories::class, 'index'])->name('categories.index');
Route::get('/device-status', [devices::class, 'statusList'])->name('devices.statusList');
Route::get('/devices', [devices::class, 'index'])->name('devices.index');
Route::get('/devices/category/{category_id}', [devices::class, 'byCategory'])->name('devices.byCategory');
Route::get('/devices/status/{type}/{value}', [devices::class, 'byStatus'])->name('devices.byStatus');
Route::get('/devices/create', [devices::class, 'create'])->name('devices.create');
Route::post('/devices', [devices::class, 'store'])->name('devices.store');
Route::get('/devices/{id}', [devices::class, 'show'])->name('devices.show');
Route::get('/devices/{id}/edit', [devices::class, 'edit'])->name('devices.edit');
Route::put('/devices/{id}', [devices::class, 'update'])->name('devices.update');
Route::delete('/devices/{id}', [devices::class, 'destroy'])->name('devices.destroy');
Route::get('/room', [classroom::class, 'index'])->name('room.index');
Route::get('/room/{id}', [classroom::class, 'show'])->name('room.show');
Route::post('/room/{id}/items', [classroom::class, 'addItem'])->name('room.items.add');
Route::delete('/room/items/{id}', [classroom::class, 'deleteItem'])->name('room.items.delete');
