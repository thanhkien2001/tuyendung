<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Candidate\DashboardController as CandidateDashboard;
use App\Http\Controllers\Candidate\ProfileController as CandidateProfile;
use App\Http\Controllers\Company\DashboardController as CompanyDashboard;
use App\Http\Controllers\Company\JobController as CompanyJobController;
use App\Http\Controllers\Company\ApplicationController as CompanyApplicationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/dang-ky', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/dang-ky', [RegisterController::class, 'register']);
    Route::get('/dang-nhap', [LoginController::class, 'showForm'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'login']);
});
Route::post('/dang-xuat', [LoginController::class, 'logout'])->name('logout');

// Public job routes
Route::get('/viec-lam', [JobController::class, 'index'])->name('jobs.index');
Route::get('/viec-lam/{job}', [JobController::class, 'show'])->name('jobs.show');

// Public company profile
Route::get('/cong-ty/{company}', [\App\Http\Controllers\CompanyProfileController::class, 'show'])->name('companies.show');
Route::post('/cong-ty/{company}/theo-doi', [\App\Http\Controllers\CompanyProfileController::class, 'toggleFollow'])->name('companies.follow')->middleware('auth');

// Candidate routes
Route::middleware(['auth', 'role:candidate'])->prefix('ung-vien')->name('candidate.')->group(function () {
    Route::get('/dashboard', [CandidateDashboard::class, 'index'])->name('dashboard');
    Route::get('/ho-so', [CandidateProfile::class, 'edit'])->name('profile.edit');
    Route::post('/ho-so', [CandidateProfile::class, 'update'])->name('profile.update');

    // AI Chatbot
    Route::post('/chat', [\App\Http\Controllers\Candidate\ChatController::class, 'send'])->name('chat');

    // Portfolio Projects
    Route::post('/du-an', [\App\Http\Controllers\Candidate\ProjectController::class, 'store'])->name('projects.store');
    Route::delete('/du-an/{project}', [\App\Http\Controllers\Candidate\ProjectController::class, 'destroy'])->name('projects.destroy');

    // CV Builder & Export PDF
    Route::get('/cv-builder', [\App\Http\Controllers\Candidate\CvBuilderController::class, 'index'])->name('cv-builder.index');
    Route::get('/cv-builder/export-pdf', [\App\Http\Controllers\Candidate\CvBuilderController::class, 'exportPdf'])->name('cv-builder.export');

    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
});

// Company routes
Route::middleware(['auth', 'role:company'])->prefix('doanh-nghiep')->name('company.')->group(function () {
    Route::get('/dashboard', [CompanyDashboard::class, 'index'])->name('dashboard');

    // Branding & Profile
    Route::get('/ho-so-thuong-hieu', [\App\Http\Controllers\Company\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/ho-so-thuong-hieu', [\App\Http\Controllers\Company\ProfileController::class, 'update'])->name('profile.update');

    // Job management
    Route::get('/tin-tuyen-dung', [CompanyJobController::class, 'index'])->name('jobs.index');
    Route::get('/tin-tuyen-dung/tao', [CompanyJobController::class, 'create'])->name('jobs.create');
    Route::post('/tin-tuyen-dung', [CompanyJobController::class, 'store'])->name('jobs.store');
    Route::get('/tin-tuyen-dung/{job}/sua', [CompanyJobController::class, 'edit'])->name('jobs.edit');
    Route::put('/tin-tuyen-dung/{job}', [CompanyJobController::class, 'update'])->name('jobs.update');
    Route::patch('/tin-tuyen-dung/{job}/dong', [CompanyJobController::class, 'close'])->name('jobs.close');
    Route::delete('/tin-tuyen-dung/{job}', [CompanyJobController::class, 'destroy'])->name('jobs.destroy');

    // Application management
    Route::get('/tin-tuyen-dung/{job}/ho-so', [CompanyApplicationController::class, 'index'])->name('applications.index');
    Route::get('/ho-so/{application}', [CompanyApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/ho-so/{application}/trang-thai', [CompanyApplicationController::class, 'updateStatus'])->name('applications.status');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // User management
    Route::get('/nguoi-dung', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/nguoi-dung/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle');

    // Job moderation
    Route::get('/tin-tuyen-dung', [AdminJobController::class, 'index'])->name('jobs.index');
    Route::get('/tin-tuyen-dung/{job}', [AdminJobController::class, 'show'])->name('jobs.show');
    Route::patch('/tin-tuyen-dung/{job}/duyet', [AdminJobController::class, 'approve'])->name('jobs.approve');
    Route::patch('/tin-tuyen-dung/{job}/tu-choi', [AdminJobController::class, 'reject'])->name('jobs.reject');
});
