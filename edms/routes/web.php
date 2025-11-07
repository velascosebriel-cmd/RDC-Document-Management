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
Route::prefix('activities/{activity}/attachments')->name('attachments.')->group(function () {
    //Route::post('/upload', [AttachmentController::class, 'upload'])->name('attachments.upload');
    Route::get('/{attachment}/view', [AttachmentController::class, 'view'])->name('view');
    Route::get('/open/{id}', [AttachmentController::class, 'open'])->name('open');
    Route::delete('/{id}', [AttachmentController::class, 'destroy'])->name('.web.destroy');
});

// Participants Management
Route::get('/participants', fn() => view('pages.participants'))
    ->name('participants');

// API Routes
Route::prefix('api')->name('api.')->group(function () {
    
    // Activities
    Route::apiResource('activities', ActivityController::class);

    
    // General Participants routes
    Route::apiResource('participants', ParticipantController::class);
    Route::patch('participants/{participant}/toggle-active', [ParticipantController::class, 'toggleActive'])
        ->name('participants.toggle-active');
    

    // Attachments
    Route::post('attachments/{attachment}/revisions', [AttachmentController::class, 'uploadRevision'])
        ->name('attachments.revisions.upload');
    Route::post('activities/{activity}/attachments', [AttachmentController::class, 'upload'])
        ->name('attachments.upload');
    Route::get('attachments/{id}/status', [AttachmentController::class, 'status'])
        ->name('attachments.status');
    Route::get('attachments/{id}/preview', [AttachmentController::class, 'preview'])
        ->name('attachments.preview');
    Route::delete('attachments/{id}', [AttachmentController::class, 'destroy'])
        ->name('attachments.api.destroy');

    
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

