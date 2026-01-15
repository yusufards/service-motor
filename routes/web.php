<?php

use Illuminate\Support\Facades\Route;


Route::get('/login', [\App\Http\Controllers\AuthController::class, 'loginForm'])->name('login')->middleware('guest');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'authenticate'])->name('authenticate')->middleware('guest');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('service-orders.index');
    });

    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    Route::get('motors/search', [\App\Http\Controllers\MotorController::class, 'search'])->name('motors.search');
    Route::resource('motors', \App\Http\Controllers\MotorController::class);
    Route::resource('service-advisors', \App\Http\Controllers\ServiceAdvisorController::class);
    Route::resource('spareparts', \App\Http\Controllers\SparepartController::class);
    Route::resource('packages', \App\Http\Controllers\PackageController::class);
    Route::resource('service-orders', \App\Http\Controllers\ServiceOrderController::class);
    Route::get('registrations/create', [\App\Http\Controllers\RegistrationController::class, 'create'])->name('registrations.create');
    Route::post('registrations', [\App\Http\Controllers\RegistrationController::class, 'store'])->name('registrations.store');

    Route::post('service-orders/{id}/add-package', [\App\Http\Controllers\ServiceOrderController::class, 'addPackage'])->name('service-orders.addPackage');
    Route::post('service-orders/{id}/add-sparepart', [\App\Http\Controllers\ServiceOrderController::class, 'addSparepart'])->name('service-orders.addSparepart');
    Route::delete('service-orders/items/{id}', [\App\Http\Controllers\ServiceOrderController::class, 'deleteItem'])->name('service-orders.deleteItem');
    Route::get('service-orders/{id}/print', [\App\Http\Controllers\ServiceOrderController::class, 'print'])->name('service-orders.print');
});
