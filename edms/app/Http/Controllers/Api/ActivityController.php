public function show(Activity $activity)
{
    $activity->load('attachments');
    return response()->json($activity);
}