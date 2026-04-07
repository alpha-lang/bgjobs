<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\JobOfferController;
use App\Http\Controllers\API\CandidateProfileController;
use App\Http\Controllers\API\RecruiterProfileController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\ContactController;
use App\Http\Controllers\API\ApplicationController;
use App\Http\Controllers\API\SavedJobController;
use App\Http\Controllers\API\Admin\AdminUserController;
use App\Http\Controllers\API\Admin\AdminMessageController;

// ============================================
// ROUTES PUBLIQUES (Sans authentification)
// ============================================

// Authentification
Route::post('/register/candidate', [AuthController::class, 'registerCandidate']);
Route::post('/register/recruiter', [AuthController::class, 'registerRecruiter']);
Route::post('/login', [AuthController::class, 'login']);

// Offres d'emploi (publiques)
Route::get('/jobs', [JobOfferController::class, 'index']);
Route::get('/jobs/{id}', [JobOfferController::class, 'show']);

// Événements (publics)
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::post('/events/{id}/register', [EventController::class, 'register']);

// Annuaire candidats (public)
Route::get('/candidates', [CandidateProfileController::class, 'index']);
Route::get('/candidates/{id}', [CandidateProfileController::class, 'show']);

// Contact
Route::post('/contact', [ContactController::class, 'send']);

// ============================================
// ROUTES PROTÉGÉES (Authentification requise)
// ============================================
Route::middleware('auth:sanctum')->group(function () {

    // ---------- AUTHENTIFICATION ----------
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // ---------- OFFRES D'EMPLOI (RECRUTEUR) ----------
    Route::post('/jobs', [JobOfferController::class, 'store']);
    Route::put('/jobs/{id}', [JobOfferController::class, 'update']);
    Route::delete('/jobs/{id}', [JobOfferController::class, 'destroy']);
    Route::get('/my-jobs', [JobOfferController::class, 'myJobs']);

    // ---------- PROFIL CANDIDAT ----------
    Route::get('/my-candidate-profile', [CandidateProfileController::class, 'myProfile']);
    Route::put('/my-candidate-profile', [CandidateProfileController::class, 'update']);

    // Upload photo de profil
    Route::post('/candidate/upload-photo', [CandidateProfileController::class, 'uploadPhoto']);

    // Gestion du CV (upload, téléchargement, suppression)
    Route::post('/candidate/upload-cv', [CandidateProfileController::class, 'uploadCV']);
    Route::get('/candidate/download-cv', [CandidateProfileController::class, 'downloadCV']);
    Route::delete('/candidate/delete-cv', [CandidateProfileController::class, 'deleteCV']);

    // ---------- PROFIL RECRUTEUR ----------
    Route::get('/my-recruiter-profile', [RecruiterProfileController::class, 'myProfile']);
    Route::put('/my-recruiter-profile', [RecruiterProfileController::class, 'update']);

    // Upload logo entreprise
    Route::post('/recruiter/upload-logo', [RecruiterProfileController::class, 'uploadLogo']);

    // ---------- CANDIDATURES ----------
    Route::get('/candidate/applications', [ApplicationController::class, 'myApplications']);
    Route::get('/recruiter/applications', [ApplicationController::class, 'receivedApplications']);
    Route::put('/recruiter/applications/{id}', [ApplicationController::class, 'updateStatus']);

    // ---------- OFFRES SAUVEGARDÉES ----------
    Route::get('/candidate/saved-jobs', [SavedJobController::class, 'index']);
    Route::post('/candidate/saved-jobs/{id}', [SavedJobController::class, 'store']);
    Route::delete('/candidate/saved-jobs/{id}', [SavedJobController::class, 'destroy']);

    // ---------- ADMINISTRATION DES OFFRES (ADMIN UNIQUEMENT) ----------
    Route::middleware('admin')->group(function () {
        // Offres en attente de validation
        Route::get('/admin/jobs/pending', [JobOfferController::class, 'pendingJobs']);
        Route::post('/admin/jobs/{id}/approve', [JobOfferController::class, 'approve']);
        Route::post('/admin/jobs/{id}/reject', [JobOfferController::class, 'reject']);
        Route::post('/admin/jobs/force-expire', [JobOfferController::class, 'forceExpire']);

        // ---------- ADMINISTRATION UTILISATEURS ----------
        Route::get('/admin/users', [AdminUserController::class, 'index']);
        Route::get('/admin/users/{id}', [AdminUserController::class, 'show']);
        Route::put('/admin/users/{id}/status', [AdminUserController::class, 'updateStatus']);

        // ---------- ADMINISTRATION MESSAGES ----------
        Route::get('/contacts', [ContactController::class, 'index']);
        Route::put('/admin/messages/{id}/read', [AdminMessageController::class, 'markAsRead']);
        Route::delete('/admin/messages/{id}', [AdminMessageController::class, 'destroy']);
    });
});