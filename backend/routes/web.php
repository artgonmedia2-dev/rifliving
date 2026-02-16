<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])->name('welcome');

// Global login route redirecting to Filament Admin (handles auth middleware redirects)
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

// Authentication Routes (Public)
Route::prefix('auth')->name('auth.')->group(function () {
    // Registration
    Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);
    
    // Pending Approval Page
    Route::get('/pending', function () {
        $user = auth()->user();
        
        // If user is already verified or not a semsar, redirect to their dashboard
        if ($user->role === 'semsar' && $user->is_verified) {
            return redirect()->route('semsar.dashboard');
        }
        
        if ($user->role === 'proprietaire') {
            return redirect()->route('proprietaire.dashboard');
        }
        
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        if ($user->role === 'client') {
            return redirect()->route('client.search');
        }
        
        return view('auth.pending');
    })->middleware('auth')->name('pending');

    // Email Verification
    Route::get('/email/verify', [\App\Http\Controllers\Auth\VerificationController::class, 'show'])->middleware('auth')->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\Auth\VerificationController::class, 'verify'])->middleware(['auth', 'signed'])->name('verification.verify');
    Route::post('/email/resend', [\App\Http\Controllers\Auth\VerificationController::class, 'resend'])->middleware(['auth', 'throttle:6,1'])->name('verification.resend');
    
    // Password Reset
    Route::get('/password/reset', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [\App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->name('password.update');

    // Logout
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->middleware('auth')->name('logout');
});

// Admin Routes are handled by Filament (App/Providers/Filament/AdminPanelProvider.php)
// Custom routes for admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role.redirect', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\DashboardController::class, 'index']);
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Users Management
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{id}/verify', [\App\Http\Controllers\Admin\UserController::class, 'verify'])->name('users.verify');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Listings Management
    Route::get('/listings', [\App\Http\Controllers\Admin\ListingController::class, 'index'])->name('listings.index');
    Route::get('/listings/{id}', [\App\Http\Controllers\Admin\ListingController::class, 'show'])->name('listings.show');
    Route::delete('/listings/{id}', [\App\Http\Controllers\Admin\ListingController::class, 'destroy'])->name('listings.destroy');
    Route::post('/listings/{id}/toggle-featured', [\App\Http\Controllers\Admin\ListingController::class, 'toggleFeatured'])->name('listings.toggle-featured');

    // Bookings Management
    Route::get('/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [\App\Http\Controllers\Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{id}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::delete('/bookings/{id}', [\App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('bookings.destroy');

    // Content Supervision & Validations
    Route::get('/validations', [\App\Http\Controllers\Admin\AdminController::class, 'validateSemsars'])->name('roles.validate-semsars');
    Route::get('/supervision', [\App\Http\Controllers\Admin\AdminController::class, 'contentSupervision'])->name('roles.content-supervision');
    // Platform Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/logo', [\App\Http\Controllers\Admin\SettingController::class, 'updateLogo'])->name('settings.update-logo');
});

// Proprietaire Routes
Route::prefix('proprietaire')->name('proprietaire.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Proprietaire\ProprietaireController::class, 'dashboard'])->name('dashboard');
    
    Route::prefix('listings')->name('listings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Proprietaire\ProprietaireController::class, 'myListings'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'edit'])->name('edit');
        Route::put('/{id}', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/delete-photo', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'deletePhoto'])->name('delete-photo');
        Route::put('/{id}/status', [\App\Http\Controllers\Proprietaire\ListingManagementController::class, 'updateStatus'])->name('update-status');
        Route::get('/{id}/choose-semsar', [\App\Http\Controllers\Proprietaire\ProprietaireController::class, 'chooseSemsar'])->name('choose-semsar');
        Route::post('/{id}/assign-semsar', [\App\Http\Controllers\Proprietaire\ProprietaireController::class, 'assignSemsar'])->name('assign-semsar');
    });
    
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Proprietaire\ProprietaireController::class, 'myBookings'])->name('index');
        Route::put('/{id}/status', [\App\Http\Controllers\Proprietaire\ProprietaireController::class, 'updateBookingStatus'])->name('update-status');
    });
});

// Semsar Routes
Route::prefix('semsar')->name('semsar.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Semsar\SemsarController::class, 'dashboard'])->name('dashboard');
    Route::get('/leads', [\App\Http\Controllers\Semsar\SemsarController::class, 'leads'])->name('leads');
    Route::get('/visits', [\App\Http\Controllers\Semsar\SemsarController::class, 'visits'])->name('visits');
    Route::get('/messages', [\App\Http\Controllers\Semsar\SemsarController::class, 'messages'])->name('messages');
});

// Client Routes
Route::prefix('client')->name('client.')->middleware(['auth'])->group(function () {
    Route::get('/search', [\App\Http\Controllers\Client\ClientController::class, 'search'])->name('search');
    Route::get('/listings/{id}', [\App\Http\Controllers\Client\ClientController::class, 'show'])->name('listings.show');
    Route::get('/bookings', [\App\Http\Controllers\Client\ClientController::class, 'myBookings'])->name('my-bookings');
    Route::get('/listings/{id}/request-visit', [\App\Http\Controllers\Client\ClientController::class, 'showRequestVisit'])->name('listings.request-visit');
    Route::post('/listings/{id}/request-visit', [\App\Http\Controllers\Client\ClientController::class, 'requestVisit'])->name('listings.request-visit.post');
    Route::get('/listings/{id}/contact', [\App\Http\Controllers\Client\ClientController::class, 'contact'])->name('contact');
    Route::post('/listings/{id}/send-message', [\App\Http\Controllers\Client\ClientController::class, 'sendMessage'])->name('send-message');
});

// Profile Routes (Authenticated)
Route::prefix('profile')->name('profile.')->middleware(['auth'])->group(function () {
    Route::get('/', [\App\Http\Controllers\ProfileController::class, 'show'])->name('show');
    Route::put('/', [\App\Http\Controllers\ProfileController::class, 'update'])->name('update');
    Route::post('/upload-cin', [\App\Http\Controllers\ProfileController::class, 'uploadCin'])->name('upload-cin');
    Route::post('/avatar', [\App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('avatar.update');
    Route::post('/cover', [\App\Http\Controllers\ProfileController::class, 'updateCover'])->name('cover.update');
    Route::get('/preferences', [\App\Http\Controllers\ProfileController::class, 'showPreferences'])->name('preferences');
    Route::put('/preferences', [\App\Http\Controllers\ProfileController::class, 'updatePreferences'])->name('update-preferences');
    Route::get('/request-history', [\App\Http\Controllers\ProfileController::class, 'requestHistory'])->name('request-history');
    Route::get('/visit-history', [\App\Http\Controllers\ProfileController::class, 'visitHistory'])->name('visit-history');
});

// Public Semsar Profile
Route::get('/semsar/{id}', [\App\Http\Controllers\ProfileController::class, 'publicProfile'])->name('semsar.public');

// Chat Routes
Route::prefix('chat')->name('chat.')->middleware(['auth'])->group(function () {
    Route::get('/', [\App\Http\Controllers\ChatController::class, 'index'])->name('index');
    Route::get('/{receiverId}', [\App\Http\Controllers\ChatController::class, 'show'])->name('show');
    Route::get('/{receiverId}/messages', [\App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('fetch-messages');
    Route::post('/{receiverId}/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('send');
    Route::post('/{messageId}/read', [\App\Http\Controllers\ChatController::class, 'markAsRead'])->name('mark-read');
    Route::get('/unread/count', [\App\Http\Controllers\ChatController::class, 'unreadCount'])->name('unread-count');
    Route::get('/whatsapp/{userId}', [\App\Http\Controllers\ChatController::class, 'redirectToWhatsApp'])->name('whatsapp');
    Route::get('/whatsapp/{userId}/{listingId}', [\App\Http\Controllers\ChatController::class, 'redirectToWhatsApp'])->name('whatsapp-listing');
});

// Reviews
Route::post('/semsar/{id}/review', [\App\Http\Controllers\Semsar\ReviewController::class, 'store'])->middleware('auth')->name('semsar.review');

// ══════════════ Pricing (Public) ══════════════
Route::get('/pricing', [\App\Http\Controllers\SubscriptionController::class, 'pricing'])->name('pricing');

// ══════════════ Subscription (Authenticated User) ══════════════
Route::prefix('subscription')->name('subscription.')->middleware(['auth'])->group(function () {
    Route::get('/my-plan', [\App\Http\Controllers\SubscriptionController::class, 'myPlan'])->name('my-plan');
    Route::get('/upgrade', [\App\Http\Controllers\SubscriptionController::class, 'showUpgradeForm'])->name('upgrade');
    Route::post('/upgrade', [\App\Http\Controllers\SubscriptionController::class, 'requestUpgrade'])->name('request-upgrade');
});

// ══════════════ Admin: Subscriptions & Upgrade Requests ══════════════
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role.redirect', 'admin'])->group(function () {
    // Subscription management
    Route::get('/subscriptions', [\App\Http\Controllers\Admin\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/subscriptions', [\App\Http\Controllers\Admin\SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::put('/subscriptions/{id}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'update'])->name('subscriptions.update');
    Route::delete('/subscriptions/{id}', [\App\Http\Controllers\Admin\SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');

    // Upgrade requests
    Route::get('/upgrade-requests', [\App\Http\Controllers\SubscriptionController::class, 'adminRequests'])->name('upgrade-requests.index');
    Route::post('/upgrade-requests/{id}/approve', [\App\Http\Controllers\SubscriptionController::class, 'approveRequest'])->name('upgrade-requests.approve');
    Route::post('/upgrade-requests/{id}/reject', [\App\Http\Controllers\SubscriptionController::class, 'rejectRequest'])->name('upgrade-requests.reject');
});

// Push Notifications
Route::post('/push-subscriptions', [App\Http\Controllers\PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
Route::delete('/push-subscriptions', [App\Http\Controllers\PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');

// ══════════════ Admin: Chatbot Management ══════════════
Route::prefix('admin/chatbot')->name('admin.chatbot.')->middleware(['auth', 'role.redirect', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'index'])->name('index');
    Route::get('/create', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'store'])->name('store');
    Route::get('/{chatbot}/edit', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'edit'])->name('edit');
    Route::put('/{chatbot}', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'update'])->name('update');
    Route::delete('/{chatbot}', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'destroy'])->name('destroy');
    Route::get('/conversations', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'conversations'])->name('conversations');
    Route::get('/conversations/{conversation}', [\App\Http\Controllers\Admin\ChatbotAdminController::class, 'conversationDetail'])->name('conversation-detail');
});

// ══════════════ Admin: Recommendation Engine ══════════════
Route::prefix('admin/recommendations')->name('admin.recommendations.')->middleware(['auth', 'role.redirect', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\RecommendationAdminController::class, 'index'])->name('index');
    Route::put('/weights', [\App\Http\Controllers\Admin\RecommendationAdminController::class, 'updateWeights'])->name('update-weights');
});

// ══════════════ Admin: Lead Intelligence & CRM ══════════════
Route::get('admin/leads', [\App\Http\Controllers\Admin\LeadPipelineController::class, 'index'])->name('admin.leads.index')->middleware(['auth', 'role.redirect', 'admin']);

// ══════════════ Admin: Business Intelligence ══════════════
Route::get('admin/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('admin.analytics.index')->middleware(['auth', 'role.redirect', 'admin']);

// ══════════════ Agency Dashboard & Management ══════════════
Route::prefix('agency')->name('agency.')->middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Agency\AgencyController::class, 'dashboard'])->name('dashboard');

    // Team Management
    Route::get('/team', [\App\Http\Controllers\Agency\AgencyController::class, 'team'])->name('team');
    Route::post('/team/invite', [\App\Http\Controllers\Agency\AgencyController::class, 'inviteMember'])->name('team.invite');
    Route::put('/team/{userId}/role', [\App\Http\Controllers\Agency\AgencyController::class, 'updateRole'])->name('team.update-role');
    Route::delete('/team/{userId}', [\App\Http\Controllers\Agency\AgencyController::class, 'removeMember'])->name('team.remove');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Agency\AgencyController::class, 'settings'])->name('settings');
    Route::put('/settings', [\App\Http\Controllers\Agency\AgencyController::class, 'updateSettings'])->name('settings.update');

    // Creation
    Route::get('/create', [\App\Http\Controllers\Agency\AgencyController::class, 'create'])->name('create');
    Route::post('/create', [\App\Http\Controllers\Agency\AgencyController::class, 'store'])->name('store');
});

