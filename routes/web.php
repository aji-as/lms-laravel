<?php

use Illuminate\Support\Facades\Route;



Route::middleware('auth')->group(function () {
    // Home
    Route::get('/', [App\Http\Controllers\Home\HomeController::class, 'index'])->name('home.index');
    Route::get('/my-class',[App\Http\Controllers\Home\HomeController::class, 'myClass'])->name('home.myclass');
    Route::get('/follow-class',[App\Http\Controllers\Home\HomeController::class,'FollowClass'])->name('home.followclass');
    Route::get('/help',[App\Http\Controllers\Home\HomeController::class, 'help'])->name('home.help');

    // Myclass
    Route::post('/class-create',[App\Http\Controllers\Home\MyClassController::class,'create'])->name('myclass.create');

    // FollowClass
    Route::post('class-join',[App\Http\Controllers\Home\FollowcClassController::class, 'join'])->name("myclass.join");
    

    // Teacher Dashboard
    Route::middleware('role:teacher')
        ->prefix('dashboard-teacher/{kelas}')
        ->group(function () {

            Route::get('/', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('dashboard.teacher');

             Route::get('/kehadiran', [App\Http\Controllers\Dashboard\AttendanceController::class, 'index'])
                ->name('teacher.kehadiran');

            Route::get('kehadiran/detail-kehadiran', [App\Http\Controllers\Dashboard\AttendanceController::class, 'detail'])
                ->name('teacher.detail-kehadiran');

            Route::get('/tugas', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('teacher.tugas');

            Route::get('/materi', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('teacher.materi');

            Route::get('/diskusi', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('teacher.diskusi');

            Route::get('/nilai', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('teacher.nilai');

            Route::get('/anggota-kelas', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('teacher.anggota-kelas');

            Route::get('/pengaturan', [App\Http\Controllers\Dashboard\TimlineController::class, 'index'])
                ->name('teacher.pengaturan');
        });

    }); 

// Auth
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.submit');



// Timeline
// Daftar Hadir
// Materi
// Tugas
// Diskusi
// nilai
// Anggota Kelas
// pengaturan

