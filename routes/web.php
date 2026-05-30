<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Resident Management
    Route::post('residents/bulk-upload', [\App\Http\Controllers\Admin\ResidentController::class, 'bulkUpload'])->name('residents.bulkUpload');
    Route::resource('residents', \App\Http\Controllers\Admin\ResidentController::class);
    
    // Contribution Management
    Route::resource('contributions', \App\Http\Controllers\Admin\ContributionController::class);
    
    // Payment Verification
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentVerificationController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/verify', [\App\Http\Controllers\Admin\PaymentVerificationController::class, 'verify'])->name('payments.verify');
});

// Profile routes (outside admin. name group to prevent breaking Breeze)
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Resident specific endpoints
Route::prefix('contribution')->name('resident.')->group(function () {
    Route::get('/{contribution}', [\App\Http\Controllers\Resident\ContributionAccessController::class, 'show'])->name('contribution.show');
    Route::post('/{contribution}/verify', [\App\Http\Controllers\Resident\ContributionAccessController::class, 'verify'])->name('contribution.verify');
    Route::post('/{contribution}/pay', [\App\Http\Controllers\Resident\ContributionAccessController::class, 'submitPayment'])->name('contribution.pay');
    Route::post('/{contribution}/logout', [\App\Http\Controllers\Resident\ContributionAccessController::class, 'logout'])->name('contribution.logout');
});

require __DIR__.'/auth.php';
