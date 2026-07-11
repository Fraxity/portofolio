<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () { return view('portofolio.index'); });
Route::get('/about', function () { return view('portofolio.about'); });
Route::get('/contact', function () { return view('portofolio.contact'); });
Route::get('/skills', [PortofolioController::class, 'skills']);
Route::get('/projects', [PortofolioController::class, 'projects']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Manajemen CRUD (Wajib Login)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Jika mengakses /admin, otomatis dialihkan ke halaman utama CRUD Skill
    Route::get('/', function() {
        return redirect('/admin/skills');
    });
    
    // Halaman CRUD Skills (Sekaligus jadi halaman utama setelah login)
    Route::get('/skills', [AdminController::class, 'skillsIndex']);
    Route::post('/skills/store', [AdminController::class, 'skillsStore']);
    Route::post('/skills/update/{id}', [AdminController::class, 'skillsUpdate']);
    Route::get('/skills/delete/{id}', [AdminController::class, 'skillsDelete']);

    // Halaman CRUD Projects
    Route::get('/projects', [AdminController::class, 'projectsIndex']);
    Route::post('/projects/store', [AdminController::class, 'projectsStore']);
    Route::post('/projects/update/{id}', [AdminController::class, 'projectsUpdate']);
    Route::get('/projects/delete/{id}', [AdminController::class, 'projectsDelete']);
});