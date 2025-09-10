<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StudentController;
use App\Models\Payment;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Auth::routes();


Route::middleware('auth')->group(function(){

    Route::get('/students',[StudentController::class,'index'])->name('students.index');

    Route::get('/students/create',[StudentController::class,'create'])->name('students.create');

    Route::post('/students',[StudentController::class,'store'])->name('students.store');

    Route::get('/students/{id}/edit',[StudentController::class,'edit'])->name('students.edit');

    Route::put('/students/{id}',[StudentController::class,'update'])->name('students.update');

    Route::delete('/students/{id}',[StudentController::class,'destroy'])->name('students.destroy');


    //payments


    Route::get('/payments',[PaymentController::class,'index'])->name('payments.index');

    Route::get('/payments/create',[PaymentController::class,'create'])->name('payments.create');

     Route::post('/payments/store',[PaymentController::class,'store'])->name('payments.store');

    Route::get('/payments/unpaid',[PaymentController::class,'unpaid'])->name('payments.unpaid');


    Route::delete('/payments/{id}',[PaymentController::class,'destroy'])->name('payments.destroy');

    Route::get('/payments/{id}/edit',[PaymentController::class,'edit'])->name('payments.edit');

Route::put('/payments/{id}',[PaymentController::class,'update'])->name('payments.update');




});