<div style='text-align: center; margin-bottom: 30px;'>
    <h1>{{ $activity->activity }}</h1>
    <h2>MEETING MINUTES</h2>
</div>

<table style='width: 100%; margin-bottom: 20px; font-size: 14px;'>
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

<h3>I. CALL TO ORDER</h3>
<p>[Time and person who called the meeting to order]</p>

<h3>II. ATTENDEES</h3>
<p>[List of attendees - see attached attendance sheet]</p>

<h3>III. APPROVAL OF AGENDA</h3>
<p>[Details about agenda approval]</p>

<h3>IV. APPROVAL OF PREVIOUS MINUTES</h3>
<p>[Status of previous minutes approval]</p>

<h3>V. REPORTS</h3>
<p>[Committee reports, officer reports, etc.]</p>

<h3>VI. OLD BUSINESS</h3>
<p>[Discussion of ongoing matters]</p>

<h3>VII. NEW BUSINESS</h3>
<p>[Discussion of new items]</p>

<h3>VIII. ANNOUNCEMENTS</h3>
<p>[Any announcements]</p>

<h3>IX. ADJOURNMENT</h3>
<p>[Time and person who adjourned the meeting]</p>

<div style='margin-top: 50px;'>
    <p>Minutes prepared by: ___________________________</p>
    <p>Date: ___________________________</p>
</div>