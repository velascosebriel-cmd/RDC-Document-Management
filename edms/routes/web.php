<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\CommentController;

// Home & Dashboard
Route::get('/', fn() => redirect()->route('meetings'));
Route::get('/dashboard', fn() => view('pages.dashboard'))->name('dashboard');
Route::get('/about', fn() => view('pages.about'))->name('about');

// Meetings & Activities
Route::get('/meetings', fn() => view('pages.meetings'))->name('meetings');
Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');
Route::get('/activities/{activity}/print-attendance', [ActivityController::class, 'printAttendance'])
    ->name('activities.print-attendance');

// NEW: Document viewer page
Route::prefix('activities/{activity}/attachments')->group(function () {
    Route::post('/upload', [AttachmentController::class, 'upload'])->name('attachments.upload');
    Route::get('/{attachment}/view', [AttachmentController::class, 'view'])->name('attachments.view');
    Route::get('/open/{id}', [AttachmentController::class, 'open'])->name('attachments.open');
    Route::delete('/{id}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
});

// Participants Management
Route::get('/participants', fn() => view('pages.participants'))
    ->name('participants');

// API Routes
Route::prefix('api')->name('api.')->group(function () {
    
    // Activities
    Route::apiResource('activities', ActivityController::class);
    Route::prefix('activities/{activity}')->group(function () {
        // Participants
        Route::get('participants', [ActivityController::class, 'participants'])
            ->name('activities.participants');
        Route::post('participants/attach', [ActivityController::class, 'attachParticipants'])
            ->name('activities.participants.attach');
        Route::delete('participants/{participant}', [ActivityController::class, 'detachParticipant'])
            ->name('activities.participants.detach');
        Route::patch('participants/{participant}/attendance', [ActivityController::class, 'updateAttendance'])
            ->name('activities.participants.attendance');
        
        // Attachments for specific activity
        Route::post('attachments', [AttachmentController::class, 'store'])
            ->name('activities.attachments.store');
        Route::get('attachments', [AttachmentController::class, 'index'])
            ->name('activities.attachments.index');
    });
    
    // General Participants routes
    Route::apiResource('participants', ParticipantController::class);
    Route::patch('participants/{participant}/toggle-active', [ParticipantController::class, 'toggleActive'])
        ->name('participants.toggle-active');
    

    // Attachments
    Route::post('activities/{activity}/attachments', [AttachmentController::class, 'upload'])
        ->name('attachments.upload');
    Route::get('attachments/{id}/status', [AttachmentController::class, 'status'])
        ->name('attachments.status');
    Route::get('attachments/{id}/preview', [AttachmentController::class, 'preview'])
        ->name('attachments.preview');
    Route::delete('attachments/{id}', [AttachmentController::class, 'destroy'])
        ->name('attachments.destroy');
    Route::get('/attachments/{id}/open', [AttachmentController::class, 'open'])->name('attachments.open');

    
    // Comments
    Route::prefix('attachments/{attachment}')->group(function () {
        Route::get('comments', [CommentController::class, 'index'])
            ->name('attachments.comments.index');
        Route::get('comments/count', [CommentController::class, 'count'])
            ->name('attachments.comments.count');
        Route::post('comments', [CommentController::class, 'store'])
            ->name('attachments.comments.store');
    });
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
    
    // Documents
    Route::post('documents/generate', [DocumentController::class, 'generate'])
        ->name('documents.generate');
    

});

Route::prefix('api')->group(function () {
    // Activities
    Route::apiResource('activities', ActivityController::class);
    
    // Attachments
    Route::post('activities/{activity}/attachments', [AttachmentController::class, 'upload'])
        ->name('attachments.upload');
    Route::get('attachments/{id}/status', [AttachmentController::class, 'status'])
        ->name('attachments.status');
    Route::get('attachments/{id}/preview', [AttachmentController::class, 'preview'])
        ->name('attachments.preview');
    Route::delete('attachments/{id}', [AttachmentController::class, 'destroy'])
        ->name('attachments.destroy');
    
    // Comments
    Route::get('attachments/{attachment}/comments', [CommentController::class, 'index'])
        ->name('comments.index');
    Route::post('attachments/{attachment}/comments', [CommentController::class, 'store'])
        ->name('comments.store');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
    
    // Documents
    Route::post('documents/generate', [DocumentController::class, 'generate'])
        ->name('documents.generate');
});