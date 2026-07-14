<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\VoterController;
use App\Http\Controllers\VotersController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PollingCategoryController;
use App\Http\Controllers\PublicVoterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(LoginController::class)->group(function () {
    Route::get('/', 'index')->name('login');
    Route::post('/login', 'authenticate')->name('authenticate');
    Route::post('/logout', 'logout')->name('logout');
});

// Routes untuk voters umum (tanpa login)
Route::prefix('public-voter')->name('public-voter.')->controller(PublicVoterController::class)->group(function () {
    Route::get('/enter-name', 'enterName')->name('enterName');
    Route::post('/enter-name', 'storeName')->name('storeName');
    Route::get('/enter-otp', 'enterOtp')->name('enterOtp');
    Route::post('/verify-otp', 'verifyOtp')->name('verifyOtp');
    Route::get('/select-category', 'selectCategory')->name('selectCategory');
    Route::get('/category/{id}', 'showCategory')->name('index');
    Route::get('/category/{category}/vote/{candidate}', 'votePage')->name('votePage');
    Route::post('/category/{category}/vote/{candidate}', 'storeVote')->name('storeVote');
    Route::get('/result', 'result')->name('result');
});

Route::middleware(['auth', 'check.user.role'])->group(function () {
    Route::prefix('dashboard')->name('dashboard.')->controller(DashboardController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/chart-data/{categoryId}', 'chartData')->name('chart-data');
        Route::get('/generate-pdf', 'generatePDF')->name('generate-pdf');
        Route::post('/send-report-emails', 'sendReportEmails')->name('send-report-emails');
    });

    Route::resource('polling-category', PollingCategoryController::class)->except(['create', 'show']);
    Route::get('polling-category/{id}/candidates', [PollingCategoryController::class, 'candidates']);
    Route::get('/polling-category/{id}/recap', [PollingCategoryController::class, 'recap'])->name('polling-category.recap');
    Route::get('/polling-category/{id}/recap/export-excel', [PollingCategoryController::class, 'exportRecapExcel'])->name('polling-category.recap.export-excel');
    Route::get('/polling-category/{category}/candidate/{candidate}/suggestions', [PollingCategoryController::class, 'candidateSuggestions'])->name('polling-category.suggestions');
    Route::get('/polling-category/{id}/vote-details', [PollingCategoryController::class, 'voteDetails'])->name('polling-category.vote-details');
    Route::put('/polling-category/{category}/close', [PollingCategoryController::class, 'close'])->name('polling-category.close');
    Route::get('/polling-category/{category}/certificate', [PollingCategoryController::class, 'certificate'])->name('polling-category.certificate');
    Route::resource('candidate', CandidateController::class)->except(['index', 'show']); // store, edit, update, destroy
    Route::get('candidate', [CandidateController::class, 'index'])->name('candidate.index'); // index
    Route::resource('voters', VotersController::class)->except(['create', 'show', 'destroy']);
    Route::get('/voters/export/excel', [VotersController::class, 'exportExcel'])->name('voters.export.excel');
    Route::get('/voters/export/pdf', [VotersController::class, 'exportPdf'])->name('voters.export.pdf');
    Route::post('/voters/import/excel', [VotersController::class, 'importExcel'])->name('voters.import.excel');
    Route::post('/voters/mass-delete', [VotersController::class, 'massDelete'])->name('voters.massDelete');
    Route::resource('admin', AdminController::class)->except(['create', 'show']);

    Route::prefix('polling-category/{category}')->group(function () {
        Route::get('/criteria', [CriteriaController::class, 'index'])->name('criteria.index');
        Route::post('/criteria', [CriteriaController::class, 'store'])->name('criteria.store');
        Route::put('/criteria/{criteria}', [CriteriaController::class, 'update'])->name('criteria.update');
        Route::delete('/criteria/{criteria}', [CriteriaController::class, 'destroy'])->name('criteria.destroy');
    });

    Route::prefix('voter')->name('voter.')->group(function () {
        // Halaman pilih category
        Route::get('/', [VoterController::class, 'selectCategory'])->name('selectCategory');
        // Halaman kandidat berdasarkan category
        Route::get('/category/{id}', [VoterController::class, 'showCategory'])->name('index');

        Route::get('/category/{category}/vote/{candidate}', [VoterController::class, 'votePage'])->name('votePage');
        Route::post('/category/{category}/vote/{candidate}', [VoterController::class, 'storeVote'])->name('storeVote');

        // Hasil voting
        Route::get('/result', [VoterController::class, 'result'])->name('result');
    });
});
