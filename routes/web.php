<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// ===== HALAMAN PUBLIK =====
Route::get('/', [PortofolioController::class, 'home'])->name('home');
Route::redirect('/about', '/')->name('about');
Route::get('/skills', [PortofolioController::class, 'skills'])->name('skills');
Route::get('/projects', [PortofolioController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [PortofolioController::class, 'projectShow'])->name('projects.show');
Route::get('/cv/download', [PortofolioController::class, 'downloadCv'])->name('cv.download');
Route::get('/certificates', [PortofolioController::class, 'certificates'])->name('certificates');
Route::get('/experiences', [PortofolioController::class, 'experiences'])->name('experiences');
Route::get('/testimonials', [PortofolioController::class, 'testimonials'])->name('testimonials');
Route::post('/testimonials', [PortofolioController::class, 'storeTestimonial'])->name('testimonials.store')->middleware('throttle:5,1');
Route::get('/blog', [PortofolioController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PortofolioController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [PortofolioController::class, 'contact'])->name('contact');
Route::post('/contact', [PortofolioController::class, 'sendMessage'])->name('contact.send')->middleware('throttle:5,1');

// ===== AUTENTIKASI ADMIN =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== AREA ADMIN (WAJIB LOGIN) =====
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Profil
    Route::get('/profile', [AdminController::class, 'profileEdit'])->name('admin.profile');
    Route::post('/profile/update', [AdminController::class, 'profileUpdate'])->name('admin.profile.update');

    // Skills
    Route::get('/skills', [AdminController::class, 'skillsIndex'])->name('admin.skills');
    Route::post('/skills/store', [AdminController::class, 'skillsStore'])->name('admin.skills.store');
    Route::post('/skills/update/{id}', [AdminController::class, 'skillsUpdate'])->name('admin.skills.update');
    Route::get('/skills/delete/{id}', [AdminController::class, 'skillsDelete'])->name('admin.skills.delete');

    // Projects
    Route::get('/projects', [AdminController::class, 'projectsIndex'])->name('admin.projects');
    Route::get('/projects/{id}/edit', [AdminController::class, 'projectsEdit'])->name('admin.projects.edit');
    Route::post('/projects/store', [AdminController::class, 'projectsStore'])->name('admin.projects.store');
    Route::post('/projects/update/{id}', [AdminController::class, 'projectsUpdate'])->name('admin.projects.update');
    Route::get('/projects/delete/{id}', [AdminController::class, 'projectsDelete'])->name('admin.projects.delete');

    // Certificates & Achievements
    Route::get('/certificates', [AdminController::class, 'certificatesIndex'])->name('admin.certificates');
    Route::post('/certificates/store', [AdminController::class, 'certificatesStore'])->name('admin.certificates.store');
    Route::post('/certificates/update/{id}', [AdminController::class, 'certificatesUpdate'])->name('admin.certificates.update');
    Route::get('/certificates/delete/{id}', [AdminController::class, 'certificatesDelete'])->name('admin.certificates.delete');

    // Experiences
    Route::get('/experiences', [AdminController::class, 'experiencesIndex'])->name('admin.experiences');
    Route::post('/experiences/store', [AdminController::class, 'experiencesStore'])->name('admin.experiences.store');
    Route::post('/experiences/update/{id}', [AdminController::class, 'experiencesUpdate'])->name('admin.experiences.update');
    Route::get('/experiences/delete/{id}', [AdminController::class, 'experiencesDelete'])->name('admin.experiences.delete');

    // Testimonials
    Route::get('/testimonials', [AdminController::class, 'testimonialsIndex'])->name('admin.testimonials');
    Route::post('/testimonials/store', [AdminController::class, 'testimonialsStore'])->name('admin.testimonials.store');
    Route::post('/testimonials/update/{id}', [AdminController::class, 'testimonialsUpdate'])->name('admin.testimonials.update');
    Route::get('/testimonials/delete/{id}', [AdminController::class, 'testimonialsDelete'])->name('admin.testimonials.delete');

    // Blog / Posts
    Route::get('/posts', [AdminController::class, 'postsIndex'])->name('admin.posts');
    Route::get('/posts/{id}/edit', [AdminController::class, 'postsEdit'])->name('admin.posts.edit');
    Route::post('/posts/store', [AdminController::class, 'postsStore'])->name('admin.posts.store');
    Route::post('/posts/update/{id}', [AdminController::class, 'postsUpdate'])->name('admin.posts.update');
    Route::get('/posts/delete/{id}', [AdminController::class, 'postsDelete'])->name('admin.posts.delete');
});
