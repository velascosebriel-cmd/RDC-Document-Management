<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Document;
use App\Models\Participant;

class DocumentController extends Controller
{
    public function generate(Request $request)
    {
        \Log::info('Generate document called', ['request_data' => $request->all()]);

        $validated = $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'attachment_id' => 'nullable|exists:attachments,id',
            'attachment_name' => 'nullable|string',
            'template_type' => 'nullable|string'
        ]);

        $activity = Activity::findOrFail($validated['activity_id']);
        $attachmentId = $validated['attachment_id'] ?? null;

        // Check if document already exists
        $query = Document::where('activity_id', $activity->id);
        if ($attachmentId) {
            $query->where('attachment_id', $attachmentId);
        }
        
        $document = $query->first();

        if ($document) {
            return response()->json([
                'success' => true,
                'document_id' => $document->id,
                'message' => 'Document already exists'
            ]);
        }

        // Determine template
        $templateName = $validated['template_type'] ?? 
                       (isset($validated['attachment_name']) 
                           ? $this->determineTemplateFromFilename($validated['attachment_name']) 
                           : 'general');
        
        // Generate document content from template
        $content = $this->generateFromTemplate($templateName, $activity);

        // Create document
        $document = Document::create([
            'activity_id' => $activity->id,
            'attachment_id' => $attachmentId,
            'template_name' => $templateName,
            'content' => $content,
            'title' => $activity->activity . ' - ' . ucfirst($templateName)
        ]);

        return response()->json([
            'success' => true,
            'document_id' => $document->id,
            'message' => 'Document created successfully'
        ]);
    }

    private function determineTemplateFromFilename(string $filename): string
    {
        $name = strtolower($filename);
        
        return match (true) {
            str_contains($name, 'attendance') => 'attendance',
            str_contains($name, 'minutes') => 'minutes',
            str_contains($name, 'report') => 'report',
            str_contains($name, 'agenda') => 'agenda',
            default => 'general'
        };
    }

    private function generateFromTemplate(string $templateName, Activity $activity)
    {
        // Prepare data for template
        $date = date('F j, Y', strtotime($activity->date));
        
        // Fetch participants for attendance template
        $participants = $templateName === 'attendance' 
            ? Participant::active()
                         ->orderBy('category')
                         ->orderBy('display_order')
                         ->get()
            : collect();
        
        // Render the Blade template from documents.templates folder
        $content = view("documents.templates.{$templateName}", [
            'activity' => $activity,
            'date' => $date,
            'participants' => $participants
        ])->render();

        return json_encode([
            'type' => $templateName,
            'title' => ucfirst($templateName),
            'activity' => $activity->activity,
            'date' => $activity->date,
            'location' => $activity->location,
            'content' => $content
        ]);
    }

    public function editor(Activity $activity, $documentId)
    {
        $document = Document::findOrFail($documentId);
        
        if ($document->activity_id !== $activity->id) {
            abort(403, 'This document does not belong to this activity');
        }

        return view('documents.editor', compact('activity', 'document'));
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'document_id' => 'required|exists:documents,id',
            'content' => 'required|string',
            'title' => 'nullable|string'
        ]);

        $document = Document::findOrFail($validated['document_id']);
        $document->update([
            'content' => $validated['content'],
            'title' => $validated['title'] ?? $document->title
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document saved successfully'
        ]);
    }
}