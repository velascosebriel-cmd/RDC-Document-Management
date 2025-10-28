<h1>{{ $activity->activity }}</h1>

<table style='width: 100%; margin-bottom: 30px; font-size: 14px;'>
    <tr>
        <td style='width: 20%;'><strong>Date:</strong></td>
        <td>{{ $date }}</td>
    </tr>
    <tr>
        <td><strong>Location:</strong></td>
        <td>{{ $activity->location }}</td>
    </tr>
    <tr>
        <td><strong>Type:</strong></td>
        <td>{{ $activity->type }}</td>
    </tr>
</table>

<p>Start editing this document...</p>