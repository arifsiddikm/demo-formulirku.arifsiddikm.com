<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Form\FormController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public Form View
Route::get('/f/{slug}', [FormController::class, 'show'])->name('forms.show');
Route::post('/f/{slug}', [FormController::class, 'submit'])->name('forms.submit');
Route::get('/f/{slug}/thanks', [FormController::class, 'thankyou'])->name('forms.thankyou');

// User Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Profile
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');

    // Forms CRUD
    Route::get('/forms/create', [FormController::class, 'create'])->name('forms.create');
    Route::post('/forms', [FormController::class, 'store'])->name('forms.store');
    Route::get('/forms/{form}/edit', [FormController::class, 'edit'])->name('forms.edit');
    Route::put('/forms/{form}', [FormController::class, 'update'])->name('forms.update');
    Route::delete('/forms/{form}', [FormController::class, 'destroy'])->name('forms.destroy');

    // Fields API
    Route::post('/forms/{form}/fields', [FormController::class, 'saveFields'])->name('forms.fields.save');

    // Responses
    Route::get('/forms/{form}/responses', [FormController::class, 'responses'])->name('forms.responses');
    Route::get('/forms/{form}/export/excel', [FormController::class, 'exportExcel'])->name('forms.export.excel');
    Route::get('/forms/{form}/export/pdf', [FormController::class, 'exportPdf'])->name('forms.export.pdf');
});

// Admin Panel
// NOTE: prefix 'admin' + name('admin.') → route names: admin.dashboard, admin.users, admin.forms, admin.profile, admin.profile.update
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::get('/forms', [AdminController::class, 'forms'])->name('forms');
    Route::delete('/forms/{form}', [AdminController::class, 'deleteForm'])->name('forms.delete');
    // FIX: Sebelumnya 'admin.admin.profile' (double prefix), sekarang cukup 'profile' → jadi 'admin.profile'
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
});
