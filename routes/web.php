<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\branchs;
use App\Http\Controllers\facilities;
use App\Http\Controllers\devices;
use App\Http\Controllers\classroom;
use App\Http\Controllers\settings;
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

Route::get('/', [branchs::class, 'get'])->name('branch.index');
Route::get('/branches/create', [branchs::class, 'create'])->name('branch.create');
Route::post('/branches', [branchs::class, 'store'])->name('branch.store');
Route::get('/branches/{branch}/edit', [branchs::class, 'edit'])->name('branch.edit');
Route::put('/branches/{branch}', [branchs::class, 'update'])->name('branch.update');
Route::delete('/branches/{branch}', [branchs::class, 'destroy'])->name('branch.destroy');

Route::get('/facilities', [facilities::class, 'get'])->name('facility.index');
Route::get('/facilities/create', [facilities::class, 'create'])->name('facility.create');
Route::post('/facilities', [facilities::class, 'store'])->name('facility.store');
Route::get('/facilities/{facility}/edit', [facilities::class, 'edit'])->name('facility.edit');
Route::put('/facilities/{facility}', [facilities::class, 'update'])->name('facility.update');
Route::delete('/facilities/{facility}', [facilities::class, 'destroy'])->name('facility.destroy');

Route::get('/room', [classroom::class, 'index'])->name('room.index');
Route::get('/room/create', [classroom::class, 'create'])->name('room.create');
Route::post('/room', [classroom::class, 'store'])->name('room.store');
Route::get('/room/{room}/edit', [classroom::class, 'edit'])->name('room.edit');
Route::put('/room/{room}', [classroom::class, 'update'])->name('room.update');
Route::delete('/room/{room}', [classroom::class, 'destroy'])->name('room.destroy');

Route::get('/devices', [devices::class, 'index'])->name('devices.index');
Route::get('/devices/{id}', [devices::class, 'detail'])->name('device.detail');

Route::get('/settings', [settings::class, 'index'])->name('settings');
Route::put('/settings', [settings::class, 'update'])->name('settings.update');
Route::post('/settings/activate', [settings::class, 'activate'])->name('settings.activate');
Route::post('/settings/deactivate', [settings::class, 'deactivate'])->name('settings.deactivate');

Route::get('/maintenance', function () {
    return view('maintenance');
})->name('maintenance');
