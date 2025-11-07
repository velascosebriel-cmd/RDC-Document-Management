<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\Attachment;
use App\Models\Participant;

class ActivityController extends Controller
{
    public function index()
    {
         return response()->json(Activity::with('attachments')->get());
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity' => 'required|string|max:255',
            'date'     => 'required|date',
            'location' => 'required|string|max:255',
            'status'   => 'required|string',
        ]);

        $activity = Activity::create($validated);

        return response()->json([
            'success'  => true,
            'activity' => $activity,
        ]);
    }


    public function show(Activity $activity)
    {
     // Load related attachments
        $activity->load('attachments');

        $attachments = $activity->attachments->map(function ($file) {
            return [
                'id' => $file->id,
                'name' => $file->name,
                'size' => $this->formatFileSize($file->size ?? 0),
                'template_type' => $this->determineTemplateFromFilename($file->name),
            ];
        })->toArray();

        return view('activities.show', compact('activity', 'attachments'));
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'activity' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ]);

        $activity->update($validated);
        return response()->json(['success' => true, 'activity' => $activity]);
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return response()->json(['success' => true]);
    }

    private function formatFileSize(int $bytes): string
    {
        if ($bytes === 0) return '0 Bytes';
        
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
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

    public function printAttendance(Activity $activity)
    {

        $participants = Participant::query()
        ->orderByRaw("CASE 
            WHEN LOWER(position) LIKE '%chairperson%' THEN 1
            WHEN LOWER(position) LIKE '%co-chair%' THEN 2
            WHEN LOWER(position) LIKE '%vice-chair%' THEN 3
            WHEN LOWER(position) LIKE '%secretary%' THEN 4
            ELSE 5 
        END")
        ->orderBy('name')
        ->get();

    return view('activities.print-attendance', [
        'activity' => $activity,
        'participants' => $participants
    ]);
    }
}