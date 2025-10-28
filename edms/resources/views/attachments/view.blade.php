@extends('layouts.app')

@section('title', 'View Attachment')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-4">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4">
        <div class="flex items-center space-x-4">
            <a href="{{ route('activities.show', $activity->id) }}" 
               class="inline-flex items-center px-4 py-2 text-base font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg shadow hover:bg-gray-50 hover:text-gray-900">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
            <h3 class="mb-0 text-2xl font-bold text-gray-800">
                📄 {{ $attachment->name }}
            </h3>
        </div>

        <div class="mt-4 sm:mt-0 sm:ml-4 flex items-center">
            <a href="{{ route('attachments.open', ['activity' => $activity->id, 'id' => $attachment->id]) }}"
               target="_blank"
               class="inline-flex items-center px-4 py-2 text-base font-semibold text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/>
                </svg>
                <span>View Original File</span>
            </a>
        </div>
    </div>

    <div class="flex bg-white rounded-lg shadow overflow-hidden h-[calc(100vh-12rem)]">
        {{-- Document Viewer Section --}}
        <div class="flex-1 min-w-0">
            @if($document ?? false)
                {{-- Show generated document content --}}
                <div class="h-full p-4 overflow-y-auto">
                    <div id="document-content" class="document-content prose max-w-none mx-auto">
                        @if(is_array($document->content) && isset($document->content['content']))
                            {!! $document->content['content'] !!}
                        @elseif(is_string($document->content))
                            {!! $document->content !!}
                        @else
                            <p class="text-muted">Document content not available</p>
                        @endif
                    </div>
                </div>
            @elseif($attachment->path)
                {{-- Show raw file content --}}
                @php
                    $mime = $attachment->mime_type;
                    $openUrl = route('attachments.open', ['activity' => $activity->id, 'id' => $attachment->id]);
                    $isOffice = Str::contains($mime, ['word', 'excel', 'presentation', 'officedocument']);
                    $isPDF = Str::contains($mime, 'pdf');
                    $isImage = Str::contains($mime, ['image']);
                    $isText = Str::contains($mime, ['text', 'json', 'csv']);
                @endphp

                @if($isPDF)
                    {{-- PDF viewer with fallback --}}
                    <div class="h-full flex flex-col">
                        <div class="flex-none px-4 py-2 bg-gray-50 border-b text-xs space-y-1">
                            <div class="flex flex-wrap gap-x-3 text-gray-600">
                                <span><span class="font-medium text-gray-700">File:</span> {{ $attachment->name }}</span>
                                <span><span class="font-medium text-gray-700">Type:</span> {{ $mime }}</span>
                                <span class="hidden md:inline"><span class="font-medium text-gray-700">URL:</span> <a href="{{ $openUrl }}" target="_blank" class="text-blue-600 hover:text-blue-700">{{ $openUrl }}</a></span>
                            </div>
                            <div class="text-gray-500">
                                <span class="font-medium text-gray-600">Debug:</span> Activity ID: {{ $activity->id }}, Attachment ID: {{ $attachment->id }}
                            </div>
                        </div>
                        <div class="flex-1 relative">
                            <iframe src="{{ $openUrl }}" 
                                class="absolute inset-0 w-full h-full" 
                                frameborder="0"
                                onerror="showPdfFallback()">
                            </iframe>
                            <div id="pdf-fallback" style="display: none;" class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center bg-white p-8 rounded-lg shadow-lg">
                                    <p class="mb-4">PDF preview not available in this browser.</p>
                                    <a href="{{ $openUrl }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Open PDF in New Tab</a>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($isImage)
                    {{-- Display images inline --}}
                    <div class="h-full bg-gray-50 flex items-center justify-center p-6">
                        <img src="{{ $openUrl }}" 
                             alt="{{ $attachment->name }}" 
                             class="max-w-full max-h-full rounded-lg shadow-lg object-contain"
                             onerror="showImageFallback()">
                        <div id="image-fallback" style="display: none;" class="text-center">
                            <p class="mb-4">Image preview not available.</p>
                            <a href="{{ $openUrl }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">View Image</a>
                        </div>
                    </div>

                @elseif($isOffice)
                    {{-- Google Docs Viewer for Office files --}}
                    <div class="h-full flex flex-col">
                        <div class="flex-1 relative">
                            <iframe src="https://docs.google.com/gview?url={{ urlencode($openUrl) }}&embedded=true"
                                class="absolute inset-0 w-full h-full"
                                frameborder="0"
                                onerror="showOfficeFallback()">
                            </iframe>
                            <div id="office-fallback" style="display: none;" class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center bg-white p-8 rounded-lg shadow-lg">
                                    <p class="mb-4">Office document preview not available.</p>
                                    <a href="{{ $openUrl }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Download File</a>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($isText)
                    {{-- Text file display with fallback --}}
                    <div class="h-full flex flex-col">
                        <div class="flex-1 relative">
                            <iframe src="{{ $openUrl }}" 
                                class="absolute inset-0 w-full h-full"
                                frameborder="0"
                                onerror="showTextFallback()">
                            </iframe>
                            <div id="text-fallback" style="display: none;" class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center bg-white p-8 rounded-lg shadow-lg">
                                    <p class="mb-4">Text preview not available.</p>
                                    <a href="{{ $openUrl }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">View Text File</a>
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="h-full flex items-center justify-center">
                        <div class="text-center p-8">
                            <p class="text-gray-600 mb-2">👀 Preview not available for this file type.</p>
                            <p class="text-gray-500 mb-4">You can download the file instead.</p>
                            <a href="{{ $openUrl }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Download File</a>
                        </div>
                    </div>
                @endif
            @else
                {{-- No document generated and no file --}}
                <div class="h-full flex items-center justify-center">
                    <div class="text-center p-8">
                        <p class="text-gray-600 mb-2">📄 No document content available.</p>
                        <p class="text-gray-500">Generate a document from the activity details page.</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Comments Section --}}
        <div class="w-80 border-l flex flex-col bg-gray-50">
            <div class="flex-none border-b bg-gray-50 px-4 py-3">
                <h5 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    💬 Comments ({{ $commentsCount ?? 0 }})
                </h5>
            </div>
            <div class="flex-1 flex flex-col min-h-0 bg-white p-4">
                <div id="comments-section" class="flex-1 flex flex-col min-h-0">
                    <div id="loading-comments" class="flex-1 flex items-center justify-center" style="display: none;">
                        <div class="text-center">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-500 border-t-transparent"></div>
                            <p class="mt-4 text-gray-600">Loading comments...</p>
                        </div>
                    </div>
                    <div id="no-comments" class="flex-1 flex items-center justify-center" style="display: none;">
                        <div class="text-center p-8">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="text-lg font-semibold text-gray-700">No comments yet</p>
                            <p class="text-gray-500 mt-2">Be the first to comment!</p>
                        </div>
                    </div>
                    <div id="comments-list" class="flex-1 overflow-y-auto px-1 py-1" style="display: none;">
                        <!-- Comments will be loaded here by JS, box is consistent -->
                    </div>
                    
                    {{-- Add comment form --}}
                    <div class="flex-none border-t pt-2 mt-2 bg-gray-50 p-0">
                        <div class="mb-2">
                            <textarea id="new-comment" 
                                      class="w-full px-4 py-2 text-base text-gray-700 bg-white border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition" 
                                      rows="3" 
                                      placeholder="Write a comment..."
                                      style="resize: vertical; min-height: 75px;"></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button id="add-comment-btn" 
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg shadow text-base text-white font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Post
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<style>
.document-content {
    font-family: 'Times New Roman', Times, serif;
    font-size: 12pt;
    line-height: 1.6;
}

.document-content table {
    border-collapse: collapse;
    width: 100%;
}

.document-content table th,
.document-content table td {
    border: 1px solid #000;
    padding: 8px;
}

.document-content h1 {
    font-size: 24pt;
    margin-bottom: 1em;
}

.document-content h2 {
    font-size: 18pt;
    margin-top: 1em;
    margin-bottom: 0.5em;
}

.document-content h3 {
    font-size: 14pt;
    margin-top: 0.8em;
    margin-bottom: 0.4em;
}
</style>
@endsection

@push('scripts')
<script>
// Fallback functions for file preview errors
function showPdfFallback() {
    document.querySelector('iframe').style.display = 'none';
    document.getElementById('pdf-fallback').style.display = 'block';
}

function showImageFallback() {
    document.querySelector('img').style.display = 'none';
    document.getElementById('image-fallback').style.display = 'block';
}

function showOfficeFallback() {
    document.querySelector('iframe').style.display = 'none';
    document.getElementById('office-fallback').style.display = 'block';
}

function showTextFallback() {
    document.querySelector('iframe').style.display = 'none';
    document.getElementById('text-fallback').style.display = 'block';
}

document.addEventListener('DOMContentLoaded', function() {
    let comments = [];
    let submittingComment = false;
    
    // Check if iframes loaded successfully after 3 seconds
    setTimeout(function() {
        const iframes = document.querySelectorAll('iframe');
        iframes.forEach(function(iframe) {
            try {
                // If iframe content is not accessible, show fallback
                if (!iframe.contentDocument || iframe.contentDocument.body.innerHTML.trim() === '') {
                    const fallbackId = iframe.id + '-fallback' || 
                                     (iframe.src.includes('google.com') ? 'office-fallback' : 
                                      iframe.src.includes('.pdf') ? 'pdf-fallback' : 'text-fallback');
                    const fallback = document.getElementById(fallbackId);
                    if (fallback) {
                        iframe.style.display = 'none';
                        fallback.style.display = 'block';
                    }
                }
            } catch (e) {
                // Cross-origin or other errors - show fallback
                const fallbackId = iframe.id + '-fallback' || 
                                 (iframe.src.includes('google.com') ? 'office-fallback' : 
                                  iframe.src.includes('.pdf') ? 'pdf-fallback' : 'text-fallback');
                const fallback = document.getElementById(fallbackId);
                if (fallback) {
                    iframe.style.display = 'none';
                    fallback.style.display = 'block';
                }
            }
        });
    }, 3000);
    
    // Load comments on page load
    loadComments();
    
    // Add comment button event listener
    document.getElementById('add-comment-btn').addEventListener('click', addComment);
    
    async function loadComments() {
        showLoading();
        try {
            const response = await fetch(`/api/attachments/{{ $attachment->id }}/comments`);
            const data = await response.json();
            comments = data.comments || [];
            displayComments();
        } catch (error) {
            console.error('Error fetching comments:', error);
            comments = [];
            displayComments();
        }
    }
    
    function showLoading() {
        document.getElementById('loading-comments').style.display = 'block';
        document.getElementById('no-comments').style.display = 'none';
        document.getElementById('comments-list').style.display = 'none';
    }
    
    function displayComments() {
        document.getElementById('loading-comments').style.display = 'none';
        
        if (comments.length === 0) {
            document.getElementById('no-comments').style.display = 'block';
            document.getElementById('comments-list').style.display = 'none';
        } else {
            document.getElementById('no-comments').style.display = 'none';
            document.getElementById('comments-list').style.display = 'block';
            
            const commentsList = document.getElementById('comments-list');
            commentsList.innerHTML = comments.map(comment => `
                <div class="bg-white rounded-lg p-3 mb-2 shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-600 text-white rounded-full flex items-center justify-center w-10 h-10 text-sm font-bold shadow-inner">
                                ${(comment.user_name || 'Anonymous').charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-800">${comment.user_name || 'Anonymous'}</div>
                                <div class="text-sm text-gray-500">${formatDateTime(comment.created_at)}</div>
                            </div>
                        </div>
                        <button onclick="deleteComment(${comment.id})" 
                                class="inline-flex items-center p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-colors duration-200"
                                title="Delete comment">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-700 whitespace-pre-wrap">${comment.comment}</p>
                </div>
            `).join('');
        }
    }
    
    async function addComment() {
        const newCommentText = document.getElementById('new-comment').value.trim();
        if (!newCommentText || submittingComment) return;
        
        submittingComment = true;
        const button = document.getElementById('add-comment-btn');
        button.textContent = 'Posting...';
        button.disabled = true;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        
        try {
            const response = await fetch(`/api/attachments/{{ $attachment->id }}/comments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                },
                body: JSON.stringify({ comment: newCommentText })
            });

            const data = await response.json();
            
            if (data.success) {
                comments.unshift(data.comment);
                document.getElementById('new-comment').value = '';
                displayComments();
                updateCommentsCount();
            } else {
                throw new Error(data.message || 'Failed to post comment');
            }
        } catch (error) {
            console.error('Error posting comment:', error);
            alert('Failed to post comment: ' + error.message);
        } finally {
            submittingComment = false;
            button.textContent = 'Post Comment';
            button.disabled = false;
        }
    }
    
    window.deleteComment = async function(commentId) {
        if (!confirm('Delete this comment?')) return;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        
        try {
            const response = await fetch(`/api/comments/${commentId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                }
            });

            const data = await response.json();
            
            if (data.success) {
                comments = comments.filter(c => c.id !== commentId);
                displayComments();
                updateCommentsCount();
            } else {
                throw new Error(data.message || 'Failed to delete comment');
            }
        } catch (error) {
            console.error('Error deleting comment:', error);
            alert('Failed to delete comment: ' + error.message);
        }
    }
    
    function updateCommentsCount() {
        const headerElement = document.querySelector('h5');
        if (headerElement) {
            headerElement.textContent = `💬 Comments (${comments.length})`;
        }
    }
    
    function formatDateTime(datetime) {
        if (!datetime) return 'N/A';
        return new Date(datetime).toLocaleString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
});
</script>
@endpush
