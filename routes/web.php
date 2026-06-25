<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Candidate\DashboardController as CandidateDashboard;
use App\Http\Controllers\Candidate\JobController as CandidateJobController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\SavedJobController;
use App\Http\Controllers\Candidate\ProfileController as CandidateProfileController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboard;
use App\Http\Controllers\Employer\CompanyController;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Employer\ApplicantController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;

// ─── Public routes ────────────────────────────────────────────────────────────

Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/welcome', 'welcome')->name('welcome');
    Route::get('/jobs', 'jobs')->name('front.jobs');
    Route::get('/jobs/list', 'jobs')->name('jobs');
});

// Job detail (public)
Route::get('/job/{id}', [CandidateJobController::class, 'show'])->name('job.show');

// Sections demo
Route::get('/sections', function () {
    return view('front.sections');
})->name('sections');

Route::view('/companies', 'front.pages.companies')->name('front.companies');
Route::view('/candidates', 'front.pages.candidates')->name('front.candidates');
Route::view('/about', 'front.pages.about')->name('front.about');
Route::view('/contact', 'front.pages.contact')->name('front.contact');
Route::view('/privacy-policy', 'front.pages.privacy')->name('front.privacy');
Route::view('/terms-conditions', 'front.pages.terms')->name('front.terms');

// ─── Guest-only routes ────────────────────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::controller(AccountController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::get('/register', 'registration')->name('register');
        Route::get('/account/login', 'login')->name('account.login');
        Route::get('/account/register', 'registration')->name('account.registration');
        Route::post('/account/process-register', 'processRegistration')->name('account.processRegistration');
        Route::post('/account/authenticate', 'authenticate')->name('account.authenticate');

        // Forgot / Reset Password
        Route::get('/account/forgot-password', 'showForgotPassword')->name('account.forgotPassword');
        Route::post('/account/forgot-password', 'sendResetLink')->name('account.sendResetLink');
        Route::get('/account/reset-password/{token}', 'showResetPassword')->name('account.resetPassword');
        Route::post('/account/reset-password', 'resetPassword')->name('account.processResetPassword');
    });
});

// ─── Authenticated routes (any role) ─────────────────────────────────────────

Route::middleware('auth')->group(function () {
    Route::controller(AccountController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/account/profile', 'profile')->name('front.account.profile');
        Route::get('/account/logout', 'logout')->name('account.logout');
        Route::post('/account/update-profile-pic', 'updateProfilePic')->name('account.updateProfilePic');
        Route::post('/account/update-profile', 'updateProfile')->name('account.updateProfile');
        Route::post('/account/change-password', 'changePassword')->name('account.changePassword');
    });
});

// ─── Candidate routes ─────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:candidate'])->prefix('candidate')->name('candidate.')->group(function () {
    Route::get('/dashboard', [CandidateDashboard::class, 'index'])->name('dashboard');
    Route::get('/applications', [CandidateApplicationController::class, 'index'])->name('applications');
    Route::get('/saved-jobs', [SavedJobController::class, 'index'])->name('saved-jobs');
    Route::get('/profile', [CandidateProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [CandidateProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/resume', [CandidateProfileController::class, 'uploadResume'])->name('profile.resume');
    Route::post('/job/{id}/apply', [CandidateJobController::class, 'apply'])->name('job.apply');
    Route::post('/job/{id}/save', [CandidateJobController::class, 'saveJob'])->name('job.save');
    Route::delete('/job/{id}/unsave', [CandidateJobController::class, 'unsaveJob'])->name('job.unsave');
});

// ─── Employer routes ──────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:employer'])->prefix('employer')->name('employer.')->group(function () {
    Route::get('/dashboard', [EmployerDashboard::class, 'index'])->name('dashboard');

    // Company
    Route::get('/profile', [CompanyController::class, 'show'])->name('profile');
    Route::get('/company', [CompanyController::class, 'show'])->name('company');
    Route::post('/company', [CompanyController::class, 'save'])->name('company.save');

    // Jobs
    Route::get('/jobs', [EmployerJobController::class, 'index'])->name('jobs');
    Route::get('/jobs/create', [EmployerJobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [EmployerJobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{id}/edit', [EmployerJobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{id}', [EmployerJobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{id}', [EmployerJobController::class, 'destroy'])->name('jobs.destroy');

    // Applicants
    Route::get('/jobs/{jobId}/applicants', [ApplicantController::class, 'index'])->name('applicants');
    Route::post('/applicants/{applicationId}/status', [ApplicantController::class, 'updateStatus'])->name('applicants.status');
});

// ─── Admin routes ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/role', [AdminUserController::class, 'changeRole'])->name('users.role');

    // Jobs
    Route::get('/jobs', [AdminJobController::class, 'index'])->name('jobs');
    Route::post('/jobs/{id}/approve', [AdminJobController::class, 'approve'])->name('jobs.approve');
    Route::post('/jobs/{id}/reject', [AdminJobController::class, 'reject'])->name('jobs.reject');
    Route::delete('/jobs/{id}', [AdminJobController::class, 'destroy'])->name('jobs.destroy');

    // Companies
    Route::get('/companies', [AdminCompanyController::class, 'index'])->name('companies');
    Route::post('/companies/{id}/approve', [AdminCompanyController::class, 'approve'])->name('companies.approve');
    Route::delete('/companies/{id}', [AdminCompanyController::class, 'destroy'])->name('companies.destroy');

    // Applications
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications');
});
