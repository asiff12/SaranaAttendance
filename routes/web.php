<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
Route::get('/riwayat', [AttendanceController::class, 'history'])->name('attendance.history');
