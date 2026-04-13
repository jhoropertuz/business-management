<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileCompanyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserCompanyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports/pdf', [DashboardController::class, 'pdf'])->name('reports.pdf');

    Route::resource('companies', CompanyController::class)->except(['show']);

    Route::get('profile/company/edit', [ProfileCompanyController::class, 'edit'])->name('profile.company.edit');
    Route::put('profile/company', [ProfileCompanyController::class, 'update'])->name('profile.company.update');

    Route::get('users/assign-company', [UserCompanyController::class, 'index'])->name('users.assign-company');
    Route::put('users/{user}/assign-company', [UserCompanyController::class, 'update'])->name('users.assign-company.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
