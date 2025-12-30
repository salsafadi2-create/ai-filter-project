<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});


Route::get('/login', function () {
    return view('login');
});

Route::get('/login-admin', function () {
    return view('dashboard/admin/login');
});

Route::get('/login-student', function () {
    return view('dashboard/student/login');
});

Route::get('/register-admin', function () {
    return view('dashboard/admin/register');
});

Route::get('/register-student', function () {
    return view('dashboard/student/register');
});

Route::post('/register', [AuthController::class, 'registerStudent'])->name('student.register.submit');


Route::get('/student-dashboard', function () {
    return view('dashboard/student/index');
});

Route::get('/admin-dashboard', function () {
    return view('dashboard/admin/index');
});
