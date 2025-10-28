<div style='text-align: center; margin-bottom: 30px;'>
    <h1>{{ $activity->activity }}</h1>
    <h2>MEETING AGENDA</h2>
</div>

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

<h3>AGENDA ITEMS</h3>

<table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>
    <thead>
        <tr style='background-color: #f0f0f0;'>
            <th style='border: 1px solid #000; padding: 10px; width: 10%;'>No.</th>
            <th style='border: 1px solid #000; padding: 10px; width: 50%;'>Topic</th>
            <th style='border: 1px solid #000; padding: 10px; width: 20%;'>Presenter</th>
            <th style='border: 1px solid #000; padding: 10px; width: 20%;'>Duration</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>1</td>
            <td style='border: 1px solid #000; padding: 10px;'>Call to Order & Opening Remarks</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>10 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>2</td>
            <td style='border: 1px solid #000; padding: 10px;'>Approval of Agenda</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>5 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>3</td>
            <td style='border: 1px solid #000; padding: 10px;'>Approval of Previous Minutes</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>5 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>4</td>
            <td style='border: 1px solid #000; padding: 10px;'>[Main Topic 1]</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>30 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>5</td>
            <td style='border: 1px solid #000; padding: 10px;'>[Main Topic 2]</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>30 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>6</td>
            <td style='border: 1px solid #000; padding: 10px;'>Open Forum / Q&A</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>20 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>7</td>
            <td style='border: 1px solid #000; padding: 10px;'>Other Matters</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>10 mins</td>
        </tr>
        <tr>
            <td style='border: 1px solid #000; padding: 10px; text-align: center;'>8</td>
            <td style='border: 1px solid #000; padding: 10px;'>Closing Remarks & Adjournment</td>
            <td style='border: 1px solid #000; padding: 10px;'></td>
            <td style='border: 1px solid #000; padding: 10px;'>5 mins</td>
        </tr>
    </tbody>
</table>