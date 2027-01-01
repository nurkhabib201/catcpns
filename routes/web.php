<?php

use App\Http\Controllers\AdminArticleCategoryController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminBackupController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSecurityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\AdminIntegrationController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PasskeyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\QuestionBankController;
use Illuminate\Support\Facades\Route;

// Public Landing Page (skorasn.id/#alur style)
Route::get('/', [HomeController::class, 'landing'])->name('landing');

// Artikel publik (tanpa login, untuk menarik pengunjung & SEO)
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/kategori/{slug}', [ArticleController::class, 'category'])->name('articles.category');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/sitemap.xml', [ArticleController::class, 'sitemap'])->name('sitemap');

// Materi belajar publik (tanpa login, untuk belajar & SEO)
Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
Route::get('/materi/twk', [MateriController::class, 'twk'])->name('materi.twk');
Route::get('/materi/tiu', [MateriController::class, 'tiu'])->name('materi.tiu');
Route::get('/materi/tkp', [MateriController::class, 'tkp'])->name('materi.tkp');
Route::get('/materi/kedinasan', [MateriController::class, 'kedinasan'])->name('materi.kedinasan');
Route::get('/materi/lainnya', [MateriController::class, 'lainnya'])->name('materi.lainnya');

// Donasi publik (luar & dalam login)
Route::get('/donasi', [DonationController::class, 'index'])->name('donation');
Route::post('/donasi/qris', [DonationController::class, 'checkout'])
    ->middleware('throttle:10,1')->name('donation.checkout');
Route::get('/donasi/status/{order}', [DonationController::class, 'status'])
    ->middleware('throttle:60,1')->name('donation.status');
Route::post('/donasi/webhook', [DonationController::class, 'webhook'])->name('donation.webhook');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->middleware('throttle:20,1')->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:20,1')->name('auth.google.callback');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])
        ->middleware('throttle:5,1')->name('password.update');
    // Login biometrik 1 klik (passkey)
    Route::post('/passkey/login/options', [PasskeyController::class, 'loginOptions'])
        ->middleware('throttle:20,1')->name('passkey.login.options');
    Route::post('/passkey/login', [PasskeyController::class, 'login'])
        ->middleware('throttle:20,1')->name('passkey.login');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Simulation & Personal Practice Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');

    Route::post('/packages/{package}/start', [ExamController::class, 'start'])->name('exam.start');
    Route::get('/exam/{session}', [ExamController::class, 'show'])->name('exam.show');
    Route::post('/exam/{session}/answer', [ExamController::class, 'saveAnswer'])->name('exam.answer');
    Route::post('/exam/{session}/ad-break/start', [ExamController::class, 'startAdBreak'])->name('exam.ad-break.start');
    Route::post('/exam/{session}/ad-break/end', [ExamController::class, 'endAdBreak'])->name('exam.ad-break.end');
    Route::post('/exam/{session}/finish', [ExamController::class, 'finish'])->name('exam.finish');
    Route::get('/exam/{session}/result', [ExamController::class, 'result'])->name('exam.result');

    Route::get('/history', [ExamController::class, 'history'])->name('exam.history');
    Route::get('/ranking', [ExamController::class, 'ranking'])->name('exam.ranking');
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.edit');
    Route::post('/passkey/register/options', [PasskeyController::class, 'registerOptions'])
        ->middleware('throttle:20,1')->name('passkey.register.options');
    Route::post('/passkey/register', [PasskeyController::class, 'register'])
        ->middleware('throttle:20,1')->name('passkey.register');
    Route::delete('/passkey/{passkey}', [PasskeyController::class, 'destroy'])->name('passkey.destroy');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Area Khusus Admin (Dashboard Admin, Peserta, Bank Soal, Backup)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/peserta', [AdminController::class, 'participants'])->name('admin.participants');
        Route::post('/admin/branding/logo', [AuthController::class, 'updateLogo'])->name('admin.branding.logo');
        Route::delete('/admin/branding/logo', [AuthController::class, 'destroyLogo'])->name('admin.branding.logo.destroy');

        // Panel Artikel (post & kategori)
        Route::get('/admin/artikel', [AdminArticleController::class, 'index'])->name('admin.articles.index');
        Route::get('/admin/artikel/buat', [AdminArticleController::class, 'create'])->name('admin.articles.create');
        Route::post('/admin/artikel', [AdminArticleController::class, 'store'])->name('admin.articles.store');
        Route::get('/admin/artikel/kategori', [AdminArticleCategoryController::class, 'index'])->name('admin.articles.categories.index');
        Route::get('/admin/artikel/kategori/buat', [AdminArticleCategoryController::class, 'create'])->name('admin.articles.categories.create');
        Route::post('/admin/artikel/kategori', [AdminArticleCategoryController::class, 'store'])->name('admin.articles.categories.store');
        Route::get('/admin/artikel/kategori/{category}/edit', [AdminArticleCategoryController::class, 'edit'])->name('admin.articles.categories.edit');
        Route::put('/admin/artikel/kategori/{category}', [AdminArticleCategoryController::class, 'update'])->name('admin.articles.categories.update');
        Route::delete('/admin/artikel/kategori/{category}', [AdminArticleCategoryController::class, 'destroy'])->name('admin.articles.categories.destroy');
        Route::get('/admin/artikel/{article}/edit', [AdminArticleController::class, 'edit'])->name('admin.articles.edit');
        Route::put('/admin/artikel/{article}', [AdminArticleController::class, 'update'])->name('admin.articles.update');
        Route::delete('/admin/artikel/{article}', [AdminArticleController::class, 'destroy'])->name('admin.articles.destroy');
        Route::post('/admin/artikel/{article}/toggle-publish', [AdminArticleController::class, 'togglePublish'])->name('admin.articles.toggle-publish');

        Route::get('/bank-soal', [QuestionBankController::class, 'index'])->name('bank.index');
        Route::get('/bank-soal/{package}', [QuestionBankController::class, 'show'])->name('bank.show');
        Route::post('/bank-soal/{package}/questions', [QuestionBankController::class, 'store'])->name('bank.questions.store');
        Route::put('/questions/{question}', [QuestionBankController::class, 'update'])->name('bank.questions.update');
        Route::delete('/questions/{question}', [QuestionBankController::class, 'destroy'])->name('bank.questions.destroy');

        // Backup & Restore Database
        Route::get('/admin/backups', [AdminBackupController::class, 'index'])->name('admin.backups');
        Route::post('/admin/backups', [AdminBackupController::class, 'store'])->name('admin.backups.store');
        Route::post('/admin/backups/upload', [AdminBackupController::class, 'uploadRestore'])->name('admin.backups.upload');
        Route::get('/admin/backups/{filename}/download', [AdminBackupController::class, 'download'])->name('admin.backups.download');
        Route::post('/admin/backups/{filename}/restore', [AdminBackupController::class, 'restore'])->name('admin.backups.restore');
        Route::delete('/admin/backups/{filename}', [AdminBackupController::class, 'destroy'])->name('admin.backups.destroy');

        // Security Advisor (Anti-DDoS, WAF, IP Blocker) & Google OAuth Settings
        Route::get('/admin/security', [AdminSecurityController::class, 'securityDashboard'])->name('admin.security');
        Route::put('/admin/security', [AdminSecurityController::class, 'updateSecuritySettings'])->name('admin.security.update');
        Route::post('/admin/security/block-ip', [AdminSecurityController::class, 'blockIp'])->name('admin.security.block-ip');
        Route::delete('/admin/security/unblock-ip/{blockedIp}', [AdminSecurityController::class, 'unblockIp'])->name('admin.security.unblock-ip');
        Route::delete('/admin/security/unlock-login/{lockout}', [AdminSecurityController::class, 'unlockLogin'])->name('admin.security.unlock-login');
        Route::post('/admin/security/scan-integrity', [AdminSecurityController::class, 'scanIntegrity'])->name('admin.security.scan-integrity');
        Route::post('/admin/security/refresh-baseline', [AdminSecurityController::class, 'refreshIntegrityBaseline'])->name('admin.security.refresh-baseline');

        Route::get('/admin/donasi', [DonationController::class, 'adminSettings'])->name('admin.donation');
        Route::put('/admin/donasi', [DonationController::class, 'updateAdminSettings'])->name('admin.donation.update');
        Route::post('/admin/donasi/{donation}/tandai-lunas', [DonationController::class, 'markPaidManually'])->name('admin.donation.mark-paid');

        Route::get('/admin/integrations', [AdminIntegrationController::class, 'index'])->name('admin.integrations');
        Route::put('/admin/integrations', [AdminIntegrationController::class, 'update'])->name('admin.integrations.update');
        Route::get('/admin/google-oauth', [AdminSecurityController::class, 'googleOAuthSettings'])->name('admin.google.settings');
        Route::put('/admin/google-oauth', [AdminSecurityController::class, 'updateGoogleOAuthSettings'])->name('admin.google.update');
    });
});

