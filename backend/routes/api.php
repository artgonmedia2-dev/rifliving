<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Api\ProfileController;

// Public Routes with rate limiting
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']); // Refresh token

    Route::get('/listings', [ListingController::class, 'index']);
    Route::get('/listings/{id}', [ListingController::class, 'show']);
    
    // Top Semsars
    Route::get('/semsars', [\App\Http\Controllers\SemsarController::class, 'index']);
    Route::get('/agents/{id}', [\App\Http\Controllers\SemsarController::class, 'show']);
});

// Protected Routes with rate limiting
Route::middleware(['auth:sanctum', 'throttle:120,1'])->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    
    // Profile & Identity
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/verify-identity', [ProfileController::class, 'verifyIdentity']);
    Route::get('/profile/preferences', [ProfileController::class, 'getPreferences']);
    Route::post('/profile/preferences', [ProfileController::class, 'updatePreferences']);
    
    // Bookings - Accessible à tous les utilisateurs authentifiés
    Route::post('/bookings', [BookingController::class, 'store']); // Client demande visite
    Route::get('/my-bookings', [BookingController::class, 'myBookings']); // Semsar & Client dashboard
    Route::patch('/bookings/{id}/status', [BookingController::class, 'updateStatus']);
    
    // Semsar & Proprio Only - La vérification de rôle est faite dans le contrôleur
    Route::get('/my-listings', [ListingController::class, 'myListings']);
    Route::post('/listings', [ListingController::class, 'store']);
    Route::put('/listings/{id}', [ListingController::class, 'update']);
    Route::delete('/listings/{id}', [ListingController::class, 'destroy']);

    // Chat
    Route::get('/chat/conversations', [ChatController::class, 'getConversations']);
    Route::get('/chat/messages/{receiverId}', [ChatController::class, 'fetchMessages']);
    Route::post('/chat/messages/{receiverId}', [ChatController::class, 'sendApiMessage']);
    Route::get('/chat/unread-count', [ChatController::class, 'unreadCount']);
    Route::post('/chat/read/{messageId}', [ChatController::class, 'markAsRead']);

    // Chatbot AI Assistant
    Route::post('/chatbot/message', [\App\Http\Controllers\Api\ChatbotApiController::class, 'sendMessage']);
    Route::get('/chatbot/history', [\App\Http\Controllers\Api\ChatbotApiController::class, 'history']);
    Route::get('/chatbot/suggestions', [\App\Http\Controllers\Api\ChatbotApiController::class, 'suggestions']);
    Route::post('/chatbot/rate', [\App\Http\Controllers\Api\ChatbotApiController::class, 'rate']);
    Route::post('/chatbot/reset', [\App\Http\Controllers\Api\ChatbotApiController::class, 'reset']);

    // Recommendation Engine
    Route::get('/recommendations', [\App\Http\Controllers\Api\RecommendationController::class, 'index']);
    Route::get('/recommendations/trending', [\App\Http\Controllers\Api\RecommendationController::class, 'trending']);
    Route::get('/listings/{id}/similar', [\App\Http\Controllers\Api\RecommendationController::class, 'similar']);
    Route::post('/listings/{id}/view', [\App\Http\Controllers\Api\RecommendationController::class, 'logView']);
    Route::post('/listings/{id}/favorite', [\App\Http\Controllers\Api\RecommendationController::class, 'toggleFavorite']);

    // Agent IA Assistance
    Route::get('/chat/{userId}/suggest-replies', [ChatController::class, 'suggestReplies']);
    Route::get('/chat/{userId}/summarize', [ChatController::class, 'summarize']);
});

// ══════════════ API Version 1 (Unified Architecture) ══════════════
Route::prefix('v1')->middleware(['throttle:120,1'])->group(function () {
    
    // Public V1
    Route::get('/listings', [\App\Http\Controllers\Api\V1\ListingController::class, 'index']);
    Route::get('/listings/{id}', [\App\Http\Controllers\Api\V1\ListingController::class, 'show']);

    // Protected V1
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/sync/catch-up', [\App\Http\Controllers\Api\V1\SyncController::class, 'catchUp']);
        Route::post('/sync/reconcile', [\App\Http\Controllers\Api\V1\SyncController::class, 'reconcile']);
        
        Route::get('/my-listings', [\App\Http\Controllers\Api\V1\ListingController::class, 'myListings']);
        Route::post('/listings', [\App\Http\Controllers\Api\V1\ListingController::class, 'store']);
        Route::put('/listings/{id}', [\App\Http\Controllers\Api\V1\ListingController::class, 'update']);
        Route::delete('/listings/{id}', [\App\Http\Controllers\Api\V1\ListingController::class, 'destroy']);

        // Chat V1
        Route::get('/chat/conversations', [\App\Http\Controllers\Api\V1\ChatController::class, 'getConversations']);
        Route::get('/chat/messages/{userId}', [\App\Http\Controllers\Api\V1\ChatController::class, 'fetchMessages']);
        Route::post('/chat/messages/{userId}', [\App\Http\Controllers\Api\V1\ChatController::class, 'sendApiMessage']);
        
        // Agent AI Assistance V1
        Route::get('/chat/{userId}/suggest-replies', [\App\Http\Controllers\Api\V1\ChatController::class, 'suggestReplies']);
        Route::get('/chat/{userId}/summarize', [\App\Http\Controllers\Api\V1\ChatController::class, 'summarize']);

        // ─── Agency Management (Multi-Tenant) ────────────────
        Route::middleware('tenant.scope')->group(function () {
            Route::get('/agencies', [\App\Http\Controllers\Api\V1\AgencyController::class, 'index']);
            Route::post('/agencies', [\App\Http\Controllers\Api\V1\AgencyController::class, 'store']);
            Route::get('/agencies/{id}', [\App\Http\Controllers\Api\V1\AgencyController::class, 'show']);
            Route::put('/agencies/{id}', [\App\Http\Controllers\Api\V1\AgencyController::class, 'update']);
            Route::get('/agencies/{id}/analytics', [\App\Http\Controllers\Api\V1\AgencyController::class, 'analytics']);

            // Team Management
            Route::get('/agencies/{agencyId}/team', [\App\Http\Controllers\Api\V1\AgencyTeamController::class, 'index']);
            Route::post('/agencies/{agencyId}/team', [\App\Http\Controllers\Api\V1\AgencyTeamController::class, 'store']);
            Route::put('/agencies/{agencyId}/team/{userId}', [\App\Http\Controllers\Api\V1\AgencyTeamController::class, 'update']);
            Route::delete('/agencies/{agencyId}/team/{userId}', [\App\Http\Controllers\Api\V1\AgencyTeamController::class, 'destroy']);
        });
    });
});




