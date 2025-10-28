@extends('layouts.app')
@section('title', 'Activity Details')

@section('content')
<div class="w-full max-w-none p-1 sm:p-2 lg:p-3 mx-auto">
    <h1 class="text-2xl font-semibold mb-2">
        Activity Details: {{ $activity->activity }}
    </h1>

    {{-- Vue component mount --}}
    <div id="activity-details-app"
         data-activity-data='@json($activity)'
         data-attachments='@json($attachments)'>
    </div>
</div>
@endsection