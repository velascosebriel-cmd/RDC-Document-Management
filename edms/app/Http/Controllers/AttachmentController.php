<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Attachment;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function upload(Request $request, Activity $activity)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        
        // Store file
        $path = $file->store('attachments', 'public');
        
        // Create attachment record
        $attachment = Attachment::create([
            'activity_id' => $activity->id,
            'name' => $request->input('name'),
            'path' => $path,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);

        return response()->json([
            'success' => true,
            'attachment' => [
                'id' => $attachment->id,
                'name' => $attachment->name,
                'size' => $attachment->size,
            ]
        ]);
    }

    public function uploadRevision(Request $request, Attachment $attachment)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Example validation
        ]);

        try {
            $file = $request->file('file');
            $filename = $file->getClientOriginalName();
            $size = $file->getSize();

            $revision = $attachment->revision + 1;
            $path = $file->storeAs('attachments', 'rev_' . $revision . '_' . $filename, 'public');

            $attachment->update([
                'revision' => $revision,
                'size' => $size,
                'path' => $path,
                'updated_at' => now(),
            ]);

            // Load the updated attachment data
            $attachment->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Revision uploaded successfully',
                'attachment' => $attachment, // Include the updated attachment data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Revision upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function view(Activity $activity, Attachment $attachment)
    {
        if ($attachment->activity_id !== $activity->id) {
            abort(403, 'This attachment does not belong to this activity.');
        }

        // Check if there's a generated document for this attachment
        $document = \App\Models\Document::where('attachment_id', $attachment->id)->first();
        
        // Get comments count
        $commentsCount = $attachment->comments()->count();

        return view('attachments.view', compact('activity', 'attachment', 'document', 'commentsCount'));
    }

    public function status($id)
    {
        $attachment = Attachment::findOrFail($id);
        
        $document = Document::where('attachment_id', $attachment->id)->first();
        $commentsCount = $attachment->comments()->count();

        return response()->json([
            'success' => true,
            'has_document' => $document !== null,
            'comments_count' => $commentsCount
        ]);
    }

    public function preview($id)
    {
        $attachment = Attachment::findOrFail($id);
        
        $document = Document::where('attachment_id', $attachment->id)->first();
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Document not generated yet. Please generate it first.'
            ], 404);
        }

        try {
            $documentData = json_decode($document->content, true);
            $content = $documentData['content'] ?? null;

            if (!$content) {
                throw new \Exception('Document content is empty');
            }

            return response()->json([
                'success' => true,
                'content' => $content,
                'title' => $document->title,
                'template_name' => $document->template_name
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $attachment = Attachment::findOrFail($id);
        
        // Delete associated documents
        Document::where('attachment_id', $attachment->id)->delete();
        
        // Delete file from storage
        if ($attachment->path && Storage::disk('public')->exists($attachment->path)) {
            Storage::disk('public')->delete($attachment->path);
        }
        
        // Delete record (comments will be cascade deleted)
        $attachment->delete();

        return response()->json(['success' => true]);
    }

    public function open(Activity $activity, $id)
    {
        $attachment = Attachment::findOrFail($id);
        
        // Verify the attachment belongs to this activity
        if ($attachment->activity_id !== $activity->id) {
            abort(403, 'This attachment does not belong to this activity.');
        }

        if (!$attachment->path || !Storage::disk('public')->exists($attachment->path)) {
            abort(404, 'File not found');
        }

        $path = storage_path('app/public/' . $attachment->path);
        $mime = mime_content_type($path);

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $attachment->name . '"',
        ]);
    }

}