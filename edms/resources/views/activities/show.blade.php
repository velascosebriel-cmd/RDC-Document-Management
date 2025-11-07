@extends('layouts.app')
@section('title', 'Activity Details')

@section('content')


<div id="activity-details-app"
         data-activity-data='@json($activity)'
         data-attachments='@json($attachments)'>
    </div>
@endsection