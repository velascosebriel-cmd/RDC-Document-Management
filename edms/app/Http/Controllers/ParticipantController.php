<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index()
    {
        return response()->json(Participant::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'agency_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $participant = Participant::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Participant added successfully.',
            'participant' => $participant,
        ]);
    }

    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'agency_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $participant->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Participant updated successfully.',
            'participant' => $participant,
        ]);
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Participant deleted successfully.',
        ]);
    }
}
