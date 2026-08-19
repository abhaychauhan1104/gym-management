<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\MembershipPlanController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// ===== Frontend Routes =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/trainers', [HomeController::class, 'trainers'])->name('trainers');
Route::get('/membership', [HomeController::class, 'membership'])->name('membership');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/page/{slug}', [HomeController::class, 'showPage'])->name('page.show');

// ===== Frontend Authentication =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\AdminPaymentController;

// ===== User & Payment Routes =====
Route::middleware('auth')->group(function () {
    Route::get('/checkout/{plan}', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/create-order', [PaymentController::class, 'createRazorpayOrder'])->name('payment.create_order');
    Route::post('/payment/process', [PaymentController::class, 'processSuccess'])->name('payment.process');
    Route::post('/payment/cash', [PaymentController::class, 'processCashPayment'])->name('payment.cash');
    Route::get('/user/invoice/{payment}', [PaymentController::class, 'showInvoice'])->name('user.invoice.show');
});

use App\Http\Controllers\UserMembershipController;
use App\Http\Controllers\Admin\MembershipManagementController;
use App\Http\Controllers\UserWalletController;
use App\Http\Controllers\Admin\WalletAndFamilyController;
use App\Http\Controllers\QrVerificationController;

// Public QR Verification Route
Route::get('/verify-membership/{token}', [QrVerificationController::class, 'verify'])->name('membership.qr.verify');

// ===== User Routes =====
Route::prefix('user')->name('user.')->middleware('auth')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/membership', [UserDashboardController::class, 'membership'])->name('membership');
    Route::get('/membership/saas', [UserMembershipController::class, 'index'])->name('membership.saas');
    Route::get('/membership/upgrade/{plan}', [UserMembershipController::class, 'showUpgrade'])->name('membership.upgrade');
    Route::post('/membership/upgrade/{plan}', [UserMembershipController::class, 'processUpgrade'])->name('membership.upgrade.process');
    Route::post('/membership/pause', [UserMembershipController::class, 'pause'])->name('membership.pause');
    Route::post('/membership/resume', [UserMembershipController::class, 'resume'])->name('membership.resume');
    Route::post('/membership/freeze', [UserMembershipController::class, 'storeFreeze'])->name('membership.freeze');
    Route::get('/wallet', [UserWalletController::class, 'index'])->name('wallet');
    Route::post('/payment/wallet', [UserWalletController::class, 'payWithWallet'])->name('payment.wallet');
    Route::post('/family-members', [UserWalletController::class, 'storeFamilyMember'])->name('family.store');
    Route::get('/membership-card/{membership}', [QrVerificationController::class, 'card'])->name('membership.card');
    Route::get('/payments', [UserDashboardController::class, 'payments'])->name('payments');
    Route::get('/bookings', [UserDashboardController::class, 'bookings'])->name('bookings');
    Route::get('/settings', [UserDashboardController::class, 'settings'])->name('settings');
    Route::put('/settings/password', [UserDashboardController::class, 'updatePassword'])->name('settings.password');
});

// ===== Admin Routes =====
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('guest');

    // Authenticated Routes
    Route::middleware('auth')->group(function () {
        Route::match(['get', 'post'], '/logout', [AdminAuthController::class, 'logout'])->name('logout');
        
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Trainers CRUD
        Route::resource('trainers', TrainerController::class);

        // Services CRUD
        Route::resource('services', ServiceController::class);

        // Membership Plans CRUD
        Route::resource('membership-plans', MembershipPlanController::class);

        // SaaS Membership Management
        Route::get('memberships', [MembershipManagementController::class, 'index'])->name('memberships.index');
        Route::get('membership-freezes', [MembershipManagementController::class, 'freezes'])->name('memberships.freezes');
        Route::post('membership-freezes/{freeze}/approve', [MembershipManagementController::class, 'approveFreeze'])->name('memberships.freezes.approve');
        Route::post('membership-freezes/{freeze}/reject', [MembershipManagementController::class, 'rejectFreeze'])->name('memberships.freezes.reject');
        Route::post('memberships/{membership}/toggle-pause', [MembershipManagementController::class, 'togglePause'])->name('memberships.toggle_pause');

        // Wallet & Family Management
        Route::get('wallets', [WalletAndFamilyController::class, 'wallets'])->name('wallets.index');
        Route::post('wallets/{user}/adjust', [WalletAndFamilyController::class, 'adjustWallet'])->name('wallets.adjust');
        Route::get('family-members', [WalletAndFamilyController::class, 'familyMembers'])->name('family.index');
        Route::post('family-members/{family}/approve', [WalletAndFamilyController::class, 'approveFamily'])->name('family.approve');
        Route::post('family-members/{family}/reject', [WalletAndFamilyController::class, 'rejectFamily'])->name('family.reject');

        // Payments & Orders
        Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        // Gallery CRUD
        Route::resource('gallery', GalleryController::class);

        // Testimonials CRUD
        Route::resource('testimonials', TestimonialController::class);

        // Manage Frontend Pages
        Route::prefix('pages')->name('pages.')->group(function () {
            Route::get('home', [PageController::class, 'editHome'])->name('home');
            Route::put('home', [PageController::class, 'updateHome'])->name('home.update');

            Route::get('about', [PageController::class, 'editAbout'])->name('about');
            Route::put('about', [PageController::class, 'updateAbout'])->name('about.update');

            Route::get('services', [PageController::class, 'editServices'])->name('services');
            Route::put('services', [PageController::class, 'updateServices'])->name('services.update');

            Route::get('trainers', [PageController::class, 'editTrainers'])->name('trainers');
            Route::put('trainers', [PageController::class, 'updateTrainers'])->name('trainers.update');

            Route::get('membership', [PageController::class, 'editMembership'])->name('membership');
            Route::put('membership', [PageController::class, 'updateMembership'])->name('membership.update');

            Route::get('gallery', [PageController::class, 'editGallery'])->name('gallery');
            Route::put('gallery', [PageController::class, 'updateGallery'])->name('gallery.update');

            Route::get('contact', [PageController::class, 'editContact'])->name('contact');
            Route::put('contact', [PageController::class, 'updateContact'])->name('contact.update');
        });

        // Contact Messages
        Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::delete('contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
