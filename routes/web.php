<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProfileController;


Route::get('/login', [AuthController::class, 'login']);
Route::post('/loginProcess', [AuthController::class, 'loginProcess'])->name('login.process');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/registerProcess', [AuthController::class, 'registerProcess'])->name('register.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update-photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');
    Route::delete('/profile/delete-photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete.photo');
});



Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/karyawan/dashboard', [KaryawanController::class, 'index'])->name('karyawan.dashboard');



    Route::resource('karyawan', KaryawanController::class);
    Route::get('/profile', [KaryawanController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [KaryawanController::class, 'update'])->name('profile.update');
    Route::delete('/karyawan', [KaryawanController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', function () {
    return redirect('/register');
});



