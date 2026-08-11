<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\XpendController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email')->middleware('throttle:3,1');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [XpendController::class, 'dashboard'])->name('dashboard');
    Route::get('/expenses', [XpendController::class, 'expenses'])->name('expenses.index');
    Route::get('/expenses/create', [XpendController::class, 'createExpense'])->name('expenses.create');
    Route::post('/expenses', [XpendController::class, 'storeExpense'])->name('expenses.store');
    Route::get('/expenses/{expense}', [XpendController::class, 'showExpense'])->name('expenses.show');
    Route::get('/expenses/{expense}/edit', [XpendController::class, 'editExpense'])->name('expenses.edit');
    Route::put('/expenses/{expense}', [XpendController::class, 'updateExpense'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [XpendController::class, 'deleteExpense'])->name('expenses.delete');
    Route::get('/expenses/{expense}/receipt', [XpendController::class, 'receipt'])->name('expenses.receipt');
    Route::get('/budget', [XpendController::class, 'budgetPage'])->name('budget.edit');
    Route::post('/budget', [XpendController::class, 'saveBudget'])->name('budget.save');
    Route::get('/household', [XpendController::class, 'householdPage'])->name('household');
    Route::post('/household', [XpendController::class, 'createHousehold'])->name('household.create');
    Route::post('/household/{household}/invite', [XpendController::class, 'invite'])->name('household.invite');
    Route::post('/household/{household}/members/{userId}', [XpendController::class, 'removeMember'])->name('household.remove');
    Route::post('/invitations/{invitation}/accept', [XpendController::class, 'acceptInvite'])->name('invitations.accept');
    Route::get('/profile', [XpendController::class, 'profile'])->name('profile');
    Route::put('/profile', [XpendController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [XpendController::class, 'changePassword'])->name('profile.password');
    Route::get('/report-a-problem', [XpendController::class, 'reportForm'])->name('reports.create');
    Route::post('/report-a-problem', [XpendController::class, 'submitReport'])->name('reports.store');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.destroy');
        Route::get('/groups', [AdminController::class, 'groups'])->name('groups');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::put('/reports/{report}', [AdminController::class, 'updateReport'])->name('reports.update');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');
    });
});
