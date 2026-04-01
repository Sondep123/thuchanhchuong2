<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EnrollmentController;   
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

// === Bài 1: Students ===
Route::get('/', function () {
    return redirect('/students');
});

Route::resource('students', StudentController::class)->only(['index', 'create', 'store']);

// === Bài 2: Products ===
Route::resource('products', ProductController::class);

// === Bài 3: Đăng ký môn học ===
Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');

// === Bài 4: Hệ thống Đơn hàng ===
Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

// === Bài 5: Hệ thống Đặt lịch ===
Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store', 'destroy']);