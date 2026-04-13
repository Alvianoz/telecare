<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDoctorController;
use App\Http\Controllers\AdminMedicineController;
use App\Http\Controllers\ChatController; // Added ChatController import
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\MentalHealthController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LonelinessScaleController;

/*
|--------------------------------------------------------------------------
| Guest Routes (Unauthenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Redirect root to login
    Route::get('/', fn() => redirect()->route('login'));

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');

    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Sign Out
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |------------------------------------------------------------------
    | Monitoring
    |------------------------------------------------------------------
    */
    Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/', [MonitoringController::class, 'index'])
            ->name('index');

        Route::post('/generate-summary', [MonitoringController::class, 'generateSummary'])
            ->name('generate-summary');
        Route::post('/generate-random', [MonitoringController::class, 'generateRandom'])
            ->name('generate-random');
    });

    // ──────────────────────────────────────────────
    // Mental Health
    // ──────────────────────────────────────────────
    Route::prefix('mental-health')->name('mental-health.')->group(function () {

        // Hub page
        Route::get('/', [MentalHealthController::class, 'index'])
            ->name('index');

        // PHQ-9 Depression Scale
        Route::get('/depression-scale', [MentalHealthController::class, 'depressionScale'])
            ->name('depression-scale');

        // PHQ-9 form submission (saves result to DB, returns JSON)
        Route::post('/depression-scale', [MentalHealthController::class, 'storeDepressionScale'])
            ->name('depression-scale.store');

        // Loneliness Scale (accessible from /mental-health/loneliness-scale)
        Route::get('/loneliness-scale', [\App\Http\Controllers\LonelinessScaleController::class, 'show'])
            ->name('loneliness-scale.show');
        Route::post('/loneliness-scale', [\App\Http\Controllers\LonelinessScaleController::class, 'submit'])
            ->name('loneliness-scale.submit');
    });

    // Loneliness Scale Questionnaire
    Route::get('/loneliness-scale', [LonelinessScaleController::class, 'show'])->name('loneliness-scale.show');
    Route::post('/loneliness-scale', [LonelinessScaleController::class, 'submit'])->name('loneliness-scale.submit');

    /*
    |------------------------------------------------------------------
    | Consultation
    |------------------------------------------------------------------
    */
    Route::prefix('consultation')->name('consultation.')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])
            ->name('index');

        Route::get('/search', [ConsultationController::class, 'search'])
            ->name('search');

        Route::get('/doctor/{id}', [ConsultationController::class, 'show'])
            ->name('show');

        Route::post('/doctor/{id}/call', [ConsultationController::class, 'call'])
            ->name('call');
    });

    Route::view('/consultation/call-doctor', 'pages.consultation-call-doctor');

    /*
    |------------------------------------------------------------------
    | Medicine Store
    |------------------------------------------------------------------
    */
    Route::prefix('medicine-store')->name('medicine.')->group(function () {
        Route::get('/', [MedicineController::class, 'index'])
            ->name('index');

        Route::get('/search', [MedicineController::class, 'search'])
            ->name('search');

        Route::get('/{id}', [MedicineController::class, 'show'])
            ->name('show');

        // Cart
        Route::post('/cart/add', [MedicineController::class, 'addToCart'])
            ->name('cart.add');

        Route::delete('/cart/remove/{id}', [MedicineController::class, 'removeFromCart'])
            ->name('cart.remove');

        Route::get('/cart', [MedicineController::class, 'cart'])
            ->name('cart');

        Route::post('/checkout', [MedicineController::class, 'checkout'])
            ->name('checkout');
    });

    /*
    |------------------------------------------------------------------
    | Device Management
    |------------------------------------------------------------------
    */
    Route::prefix('device')->name('device.')->group(function () {
        Route::get('/', [DeviceController::class, 'index'])
            ->name('index');

        Route::post('/add', [DeviceController::class, 'store'])
            ->name('store');

        Route::get('/{id}', [DeviceController::class, 'show'])
            ->name('show');

        Route::put('/{id}', [DeviceController::class, 'update'])
            ->name('update');

        Route::delete('/{id}', [DeviceController::class, 'destroy'])
            ->name('destroy');
    });

    /*
    |------------------------------------------------------------------
    | User Profile
    |------------------------------------------------------------------
    */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])
            ->name('index');

        Route::get('/account', [ProfileController::class, 'account'])
            ->name('account');

        Route::put('/account', [ProfileController::class, 'updateAccount'])
            ->name('account.update');

        Route::get('/notifications', [ProfileController::class, 'notifications'])
            ->name('notifications');

        Route::put('/notifications', [ProfileController::class, 'updateNotifications'])
            ->name('notifications.update');

        Route::get('/security', [ProfileController::class, 'security'])
            ->name('security');

        Route::put('/security', [ProfileController::class, 'updateSecurity'])
            ->name('security.update');

        Route::delete('/delete', [ProfileController::class, 'destroy'])
            ->name('destroy');
    });

    // Admin Doctor CRUD
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('doctors', AdminDoctorController::class);
        Route::resource('medicines', AdminMedicineController::class);
    });

    // ── Chat ─────────────────────────────────────────────────────────────────
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/{contact}', [ChatController::class, 'show'])->name('show');
        Route::post('/{contact}', [ChatController::class, 'store'])->name('store');
    });

    // Dashboard redirect — send root authenticated users to monitoring
    Route::get('/dashboard', fn() => redirect()->route('monitoring.index'))
        ->name('dashboard');
});