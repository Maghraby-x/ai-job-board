<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminJobController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');

    Route::get('/candidate/dashboard', [JobController::class, 'dashboard'])->name('candidate.dashboard');
    Route::get('/profile/edit', [CandidateController::class, 'editProfile'])->name('candidate.profile.edit');
    Route::put('/profile', [CandidateController::class, 'updateProfile'])->name('candidate.profile.update');
    Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::delete('/jobs/{job}/cancel', [JobController::class, 'cancel'])->name('jobs.cancel');
    Route::get('/my-applications', [JobController::class, 'myApplications'])->name('candidate.applications');
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/candidates', [AdminController::class, 'candidates'])->name('candidates');
    Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
    Route::resource('jobs', AdminJobController::class)->except(['show']);
});
