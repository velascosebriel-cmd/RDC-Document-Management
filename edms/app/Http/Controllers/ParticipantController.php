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
            'office_agency' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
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
       try {
        $validated = $request->validate([
            'office_agency' => 'sometimes|required|string|max:255',
            'name' => 'sometimes|required|string|max:255',
            'position' => 'sometimes|required|string|max:255',
            'category' => 'nullable|string|max:100',
        ]);

        $participant->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Participant updated successfully.',
            'participant' => $participant,
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Update failed',
            'error' => $e->getMessage()
        ], 500);
    }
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
