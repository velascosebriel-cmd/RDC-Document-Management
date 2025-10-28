<div style='text-align: center; margin-bottom: 30px;'>
    <p style='font-size: 14px; line-height: 1.5;'>
        <strong>Republic of the Philippines</strong><br>
        Regional Development Council<br>
        Cordillera Administrative Region
    </p>
    <h1 style='text-decoration: underline; margin: 20px 0;'>A T T E N D A N C E</h1>
</div>

<table style='width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 14px;'>
    <tr>
        <td style='border: 1px solid #000; padding: 8px; width: 15%;'><strong>ACTIVITY</strong></td>
        <td style='border: 1px solid #000; padding: 8px;'><strong>{{ $activity->activity }}</strong></td>
    </tr>
    <tr>
        <td style='border: 1px solid #000; padding: 8px;'><strong>DATE</strong></td>
        <td style='border: 1px solid #000; padding: 8px;'>{{ $date }}</td>
    </tr>
    <tr>
        <td style='border: 1px solid #000; padding: 8px;'><strong>VENUE</strong></td>
        <td style='border: 1px solid #000; padding: 8px;'>{{ $activity->location }}</td>
    </tr>
</table>

<table style='width: 100%; border-collapse: collapse; font-size: 12px;'>
    <thead>
        <tr style='background-color: #f0f0f0;'>
            <th style='border: 1px solid #000; padding: 10px; text-align: left; width: 25%;'>NAME</th>
            <th style='border: 1px solid #000; padding: 10px; text-align: left; width: 20%;'>POSITION</th>
            <th style='border: 1px solid #000; padding: 10px; text-align: left; width: 25%;'>OFFICE / AGENCY</th>
            <th style='border: 1px solid #000; padding: 10px; text-align: center; width: 10%;'>SEX</th>
            <th style='border: 1px solid #000; padding: 10px; text-align: left; width: 20%;'>SIGNATURE</th>
        </tr>
        <tr style='background-color: #f9f9f9;'>
            <th style='border: 1px solid #000; padding: 5px;'></th>
            <th style='border: 1px solid #000; padding: 5px;'></th>
            <th style='border: 1px solid #000; padding: 5px;'></th>
            <th style='border: 1px solid #000; padding: 5px; text-align: center;'>M / F</th>
            <th style='border: 1px solid #000; padding: 5px;'></th>
        </tr>
    </thead>
    <tbody>
        @php
            $counter = 1;
            $categories = ['HOR', 'Representatives', 'LGUs', 'RLAs/NGAs', 'PSRs', 'SNVMS', 'GUEST'];
        @endphp

        @foreach ($categories as $category)
            @php
                $categoryParticipants = $participants->where('category', $category);
            @endphp
            
            @if ($categoryParticipants->count() > 0)
                <tr>
                    <td colspan="5" style='border: 1px solid #000; padding: 8px; background-color: #e8e8e8;'>
                        <strong>{{ $category }}:</strong>
                    </td>
                </tr>
                
                @foreach ($categoryParticipants as $participant)
                <tr>
                    <td style='border: 1px solid #000; padding: 8px; height: 35px;'>
                        {{ $counter }}. {{ $participant->name }}
                    </td>
                    <td style='border: 1px solid #000; padding: 8px;'>{{ $participant->position }}</td>
                    <td style='border: 1px solid #000; padding: 8px;'>{{ $participant->office_agency }}</td>
                    <td style='border: 1px solid #000; padding: 8px; text-align: center;'>
                        @if ($participant->sex === 'Male')
                            ✓
                        @endif
                    </td>
                    <td style='border: 1px solid #000; padding: 8px;'></td>
                </tr>
                @php $counter++; @endphp
                @endforeach
            @endif
        @endforeach

        {{-- Add empty rows if needed --}}
        @for ($i = $counter; $i <= 50; $i++)
        <tr>
            <td style='border: 1px solid #000; padding: 8px; height: 35px;'>{{ $i }}. </td>
            <td style='border: 1px solid #000; padding: 8px;'></td>
            <td style='border: 1px solid #000; padding: 8px;'></td>
            <td style='border: 1px solid #000; padding: 8px; text-align: center;'></td>
            <td style='border: 1px solid #000; padding: 8px;'></td>
        </tr>
        @endfor
    </tbody>
</table>

<div style='margin-top: 30px; font-size: 12px;'>
    @php
        $totalParticipants = $participants->count();
        $maleCount = $participants->where('sex', 'Male')->count();
        $femaleCount = $participants->where('sex', 'Female')->count();
    @endphp
    <p><strong>Total Attendees:</strong> {{ $totalParticipants }}</p>
    <p><strong>Male:</strong> {{ $maleCount }} <strong>Female:</strong> {{ $femaleCount }}</p>
</div>