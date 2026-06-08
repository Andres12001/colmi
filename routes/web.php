<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\CvAnalysisController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IaChatController;

// Maintenance access route
Route::match(['get', 'post'], '/maintenance-access', [MaintenanceController::class, 'accessForm'])->name('maintenance.access');

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send')->middleware('throttle:10,1');

Route::get('/terminos', function () {
    return view('legal.terms');
})->name('legal.terms');

Route::get('/privacidad', function () {
    return view('legal.privacy');
})->name('legal.privacy');

Route::get('/cookies', function () {
    return view('legal.cookies');
})->name('legal.cookies');

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Password Reset
    Route::get('/olvide-contrasena', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/olvide-contrasena', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/restablecer-contrasena', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Email Verification (requires auth but NOT verified)
Route::middleware('auth')->group(function () {
    Route::get('/verificar-email', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/verificar-email/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/verificar-email/reenviar', [AuthController::class, 'resendVerificationEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Authenticated AND verified routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Contact
    Route::get('/contacto', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/contacto', [ContactController::class, 'send'])->name('contact.send');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/perfil', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/perfil/cambiar-contrasena', [ProfileController::class, 'changePassword'])->name('profile.changePassword');
    Route::delete('/perfil', [ProfileController::class, 'deleteAccount'])->name('profile.deleteAccount');

    // Tickets
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/nuevo', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/responder', [TicketController::class, 'reply'])->name('tickets.reply');

    // CVs
    Route::get('/cvs', [CvController::class, 'index'])->name('cvs.index');
    Route::get('/cvs/crear', [CvController::class, 'create'])->name('cvs.create')->middleware('cv.limit');
    Route::post('/cvs', [CvController::class, 'store'])->name('cvs.store')->middleware('cv.limit');
    Route::get('/cvs/{cv}/editar', [CvController::class, 'edit'])->name('cvs.edit');
    Route::put('/cvs/{cv}', [CvController::class, 'update'])->name('cvs.update');
    Route::delete('/cvs/{cv}', [CvController::class, 'destroy'])->name('cvs.destroy');
    Route::get('/cvs/{cv}/preview', [CvController::class, 'preview'])->name('cvs.preview');
    Route::get('/cvs/{cv}/preview-data', [CvController::class, 'previewData'])->name('cvs.preview-data');
    Route::get('/cvs/{cv}/descargar', [CvController::class, 'download'])->name('cvs.download')->middleware('download.limit');
    Route::post('/cvs/{cv}/live-preview', [CvController::class, 'livePreview'])->name('cvs.live-preview');
    Route::post('/cvs/{cv}/upload-photo', [CvController::class, 'uploadPhoto'])->name('cvs.upload-photo');
    Route::delete('/cvs/{cv}/delete-photo', [CvController::class, 'deletePhoto'])->name('cvs.delete-photo');
    Route::get('/cv-photos/{filename}', [CvController::class, 'servePhoto'])->name('cvs.photo')->where('filename', '[a-zA-Z0-9_\-]+\.jpg');
    Route::post('/cvs/{cv}/analizar', [CvAnalysisController::class, 'analyzeFromCv'])->name('cvs.analyze-direct');

    // ColmiAI Chat
    Route::get('/ia', [IaChatController::class, 'index'])->name('ia.index');
    Route::post('/ia/send', [IaChatController::class, 'send'])->name('ia.send')->middleware('throttle:30,1');

    // AI Assistant
    Route::post('/ai/generate-summary', [AiController::class, 'generateSummary'])->name('ai.summary')->middleware('throttle:10,1');
    Route::post('/ai/generate-experience', [AiController::class, 'generateExperienceDescription'])->name('ai.experience')->middleware('throttle:10,1');
    Route::post('/ai/suggest-skills', [AiController::class, 'suggestSkills'])->name('ai.skills')->middleware('throttle:10,1');
    Route::post('/ai/fill-cv', [AiController::class, 'fillCv'])->name('ai.fill-cv')->middleware('throttle:6,1');

    // Plans & Payments
    Route::get('/planes', [PlanController::class, 'index'])->name('plans.index');
    Route::post('/planes/{plan}/subscribe', [PlanController::class, 'subscribe'])->name('plans.subscribe');
    Route::get('/payment/success', [PlanController::class, 'success'])->name('payment.success');
    Route::get('/payment/cancel', [PlanController::class, 'cancel'])->name('payment.cancel');

    // MercadoPago
    Route::post('/planes/{plan}/subscribe-mp', [PlanController::class, 'subscribeWithMp'])->name('plans.subscribe.mp');
    Route::get('/payment/mp/success', [PlanController::class, 'successMp'])->name('payment.mp.success');
    Route::get('/payment/mp/cancel', [PlanController::class, 'cancelMp'])->name('payment.mp.cancel');

    // CV Analysis
    Route::get('/analisis', [CvAnalysisController::class, 'index'])->name('analysis.index');
    Route::get('/analisis/nuevo', [CvAnalysisController::class, 'create'])->name('analysis.create');
    Route::post('/analisis', [CvAnalysisController::class, 'store'])->name('analysis.store');
    Route::get('/analisis/{analysis}', [CvAnalysisController::class, 'show'])->name('analysis.show');
    Route::delete('/analisis/{analysis}', [CvAnalysisController::class, 'destroy'])->name('analysis.destroy');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/planes', [AdminController::class, 'plans'])->name('plans');
        Route::put('/planes/{plan}', [AdminController::class, 'updatePlan'])->name('plans.update');
        Route::get('/usuarios', [AdminController::class, 'users'])->name('users');
        Route::patch('/usuarios/{user}/toggle-role', [AdminController::class, 'toggleUserRole'])->name('users.toggleRole');
        Route::delete('/usuarios/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::post('/usuarios/{user}/reset-downloads', [AdminController::class, 'resetUserDownloads'])->name('users.resetDownloads');
        Route::get('/cvs', [AdminController::class, 'cvs'])->name('cvs');
        Route::get('/configuracion', [AdminController::class, 'settings'])->name('settings');
        Route::post('/cache/clear', [AdminController::class, 'clearCache'])->name('cache.clear');

        // Mantenimiento
        Route::get('/mantenimiento', [MaintenanceController::class, 'index'])->name('maintenance');
        Route::post('/mantenimiento/toggle', [MaintenanceController::class, 'toggle'])->name('maintenance.toggle');
        Route::post('/mantenimiento/password', [MaintenanceController::class, 'updatePassword'])->name('maintenance.password');
        Route::post('/mantenimiento/message', [MaintenanceController::class, 'updateMessage'])->name('maintenance.message');

        // Tickets admin
        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/responder', [AdminTicketController::class, 'reply'])->name('tickets.reply');
        Route::patch('/tickets/{ticket}/estado', [AdminTicketController::class, 'updateStatus'])->name('tickets.status');
    });
});
