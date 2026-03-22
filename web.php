<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

Route::get('/', [AuthController::class, 'login']);
//Route::get('/admin/login', [AdminController::class, 'login']);
//Route::post('/admin/login', [AdminController::class, 'adminlogin']);
Route::get('/admindash', [AdminController::class, 'adminDashboard']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/attendance',[AttendanceController::class,'showAttendance']);
Route::get('/attendance',[AttendanceController::class,'takeAttendance']);
Route::get('/home',[HomeController::class,'showhome']);
//Route::get('/profile', [ProfileController::class, 'index']);
Route::get('/profile', [ProfileController::class, 'index'])->name('teacher.profile');

// Route to show the edit form
Route::get('/teacher/profile/edit', [ProfileController::class, 'edit'])->name('teacher.profile.edit');

// Route to process the update (Use PUT or POST)
Route::put('/teacher/profile/update', [ProfileController::class, 'updateProfile'])->name('teacher.profile.update');
Route::get('/dashboard', [AttendanceController::class, 'dashboard']);
Route::get('/admindashboard', [AttendanceController::class, 'admindash']);
// Route for Teacher Excel Export
Route::get('/export-teachers-excel', [AttendanceController::class, 'exportTeacherExcel'])->name('teacher.export');
//Route::get('/export-excel',[AttendanceController::class,'exportExcel']);
//Route::get('/attendance', [AttendanceController::class, 'attendanceForm']);
Route::post('/attendance', [AttendanceController::class, 'storeAttendance']);
Route::get('/admin/export-excel',[AdminController::class,'exportExcel'])->name('admin.exportExcel');
// Route to view a specific teacher's profile as an admin
Route::get('/admin/teacher/profile/{id}', [AdminController::class, 'viewTeacherProfile'])->name('admin.view.teacher');
Route::get('/admin/teacher/edit/{id}', [AdminController::class, 'edit'])->name('admin.teacher.edit');

// Route to handle the Update logic (using PUT or PATCH is standard for updates)
Route::put('/admin/teacher/update/{id}', [AdminController::class, 'update'])->name('admin.teacher.update');
Route::get('/report', [AttendanceController::class, 'showreport']);
Route::get('/admin/index', [AdminController::class, 'adminReport'])->name('admin.index');
Route::get('/admin/teachers', [AdminController::class, 'manageTeachers'])->name('admin.teachers');
Route::get('/logout', [AuthController::class, 'logout']);

