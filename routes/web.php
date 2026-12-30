<?php

use App\Http\Controllers\AdminBackupController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSecurityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\QuestionBankController;
use Illuminate\Support\Facades\Route;

// Public Landing Page (skorasn.id/#alur style)
Route::get('/', [HomeController::class, 'landing'])->name('landing');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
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
    Route::post('/exam/{session}/finish', [ExamController::class, 'finish'])->name('exam.finish');
    Route::get('/exam/{session}/result', [ExamController::class, 'result'])->name('exam.result');

    Route::get('/history', [ExamController::class, 'history'])->name('exam.history');
    Route::get('/ranking', [ExamController::class, 'ranking'])->name('exam.ranking');
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Checkout & Pembayaran QRIS (SumoPod)
    Route::get('/checkout/{plan?}', [PaymentGatewayController::class, 'checkout'])->name('payment.checkout');
    Route::post('/checkout', [PaymentGatewayController::class, 'processCheckout'])->name('payment.process');
    Route::get('/payment/callback', [PaymentGatewayController::class, 'callback'])->name('payment.callback');

    // Area Khusus Admin (Dashboard Admin, Peserta, Bank Soal, Backup & Payment Gateway)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/peserta', [AdminController::class, 'participants'])->name('admin.participants');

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

        // Pengaturan Payment Gateway SumoPod & Transaksi
        Route::get('/admin/payment-gateway', [PaymentGatewayController::class, 'settings'])->name('admin.payment.settings');
        Route::put('/admin/payment-gateway', [PaymentGatewayController::class, 'updateSettings'])->name('admin.payment.update');
        Route::get('/admin/transactions', [PaymentGatewayController::class, 'transactions'])->name('admin.transactions');
        Route::post('/admin/transactions/{transaction}/mark-paid', [PaymentGatewayController::class, 'markPaid'])->name('admin.transactions.mark-paid');

        // Security Advisor (Anti-DDoS, WAF, IP Blocker) & Google OAuth Settings
        Route::get('/admin/security', [AdminSecurityController::class, 'securityDashboard'])->name('admin.security');
        Route::put('/admin/security', [AdminSecurityController::class, 'updateSecuritySettings'])->name('admin.security.update');
        Route::post('/admin/security/block-ip', [AdminSecurityController::class, 'blockIp'])->name('admin.security.block-ip');
        Route::delete('/admin/security/unblock-ip/{blockedIp}', [AdminSecurityController::class, 'unblockIp'])->name('admin.security.unblock-ip');

        Route::get('/admin/google-oauth', [AdminSecurityController::class, 'googleOAuthSettings'])->name('admin.google.settings');
        Route::put('/admin/google-oauth', [AdminSecurityController::class, 'updateGoogleOAuthSettings'])->name('admin.google.update');
    });
});

// Webhook Publik SumoPod (CSRF dikecualikan di bootstrap/app.php)
Route::post('/webhooks/sumopod', [PaymentGatewayController::class, 'webhook'])->name('webhooks.sumopod');
