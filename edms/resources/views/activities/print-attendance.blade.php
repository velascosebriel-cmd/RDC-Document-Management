
<!DOCTYPE html>
<html>
<head>
    <title>Attendance List - {{ $activity->activity }}</title>
    <style>
        @page {
            margin: 0.25in;
            
        }
        body { 
            font-family: Arial, sans-serif; 
            margin: auto; 
            padding: 10px; 
            font-size: .9em;
            width: 297mm;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        h1 { 
            margin-bottom: 4px; 
            font-size: 18pt;
        }
        .info { 
            margin-bottom: 20px; 
            text-align: center; 
            line-height: 1.4;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
        }
        th, td { 
            border: 1px solid #333; 
            padding: 8px; 
        }
        th { 
            background: #2563eb; 
            color: white; 
        }
        .print-footer { 
            margin-top: 20px; 
            font-size: 9pt; 
            color: #666; 
            text-align: right;
        }
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
            padding: 10px 18px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
        }
        .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        margin-left: 35px;
        }
    
        .info-table td {
        border: none;
        padding: 2px;
        }
    
        .info-table td:first-child {
        width: 80px;
        }
    
        .info-table td:nth-child(2) {
        width: 20px;
        text-align: center;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>


    <div class="header">
        <div style="display: flex; justify-content: center; gap: 20px; margin-bottom: 20px;">            
            <img src="{{ asset('storage/Bagong_Pilipinas_logo.png') }}" alt="Logo" style="height: 80px;">
            <img src="{{ asset('storage/RDC_logo.jpg') }}" alt="Logo" style="height: 80px;">
            <img src="{{ asset('storage/CAR_Logo.jpg') }}" alt="Logo" style="height: 80px;">
        </div>  
        <div class="info" style=" font-family:Trajan Pro">
                    Republic of the Phillippines <br>
   
        <strong style="font-size: 14pt;"> Regional Development Council</strong><br>
        Cordillera Administrative Region <br>
        </div>
        <h1><u>ATTENDANCE</u></h1>
        
        
    </div>

    <div>  
        <table  class ="info-table">
            <tr>
                <td style="width: 100px;">
                    ACTIVITY
                </td>
                <td>
                    :
                </td>
                <td>
                    <strong>{{ $activity->activity }}</strong>
                </td>
            </tr>
            <tr>
                <td style="width: 100px;">
                    DATE
                </td>
                <td>
                    :
                </td>
                <td>
                    <strong>{{ \Carbon\Carbon::parse($activity->date)->format('F j, Y g:i A') }}</strong>
                </td>
            </tr>
            <tr>
                <td style="width: 100px;">
                    VENUE
                </td>
                <td>
                    :
                </td>
                <td>
                    <strong>{{ $activity->location }}</strong>
                </td>
            </tr>            
        </table>
    </div>


    <table>
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>Name</th>
                <th>Position</th>
                <th>Agency</th>
                <th style="width: 50px;">Sex</th>                
                <th style="width: 120px;">Signature</th>
            </tr>
        </thead>
        
        <tbody>
            @php
        $counter = 1;
        $categories = ['RDC', 'HOR', 'LGUs', 'RLAs/NGAs', 'PSRs', 'SNVMs'];
        $rdcPositions = [
            'Chairperson',
            'Vice-Chair',
            'Co-Chair',
            'Secretary'
        ];
        
        // Group participants by category
        $categoryParticipants = [];
        foreach ($categories as $category) {
            $participants_in_category = $participants->filter(function($p) use ($category) {
                return $p->category === $category;
            });

            // Sort RDC category by position priority
            if ($category === 'RDC') {
                $categoryParticipants[$category] = $participants_in_category->sort(function($a, $b) use ($rdcPositions) {
                    $posA = array_search(trim($a->position), $rdcPositions);
                    $posB = array_search(trim($b->position), $rdcPositions);
                    
                    // If both positions are in priority list
                    if ($posA !== false && $posB !== false) {
                        return $posA - $posB;
                    }
                    // If only first position is in priority list
                    if ($posA !== false) {
                        return -1;
                    }
                    // If only second position is in priority list
                    if ($posB !== false) {
                        return 1;
                    }
                    // If neither position is in priority list, sort alphabetically
                    return strcmp($a->name, $b->name);
                });
            } else {
                $categoryParticipants[$category] = $participants_in_category;
            }
        }
        $totalParticipants = $participants->count();
    @endphp

            <!-- Display Category Groups -->
            
            @foreach($categories as $category)
                @if($categoryParticipants[$category]->isNotEmpty())
                    <tr>
                        <td colspan="6" style="background-color: #f3f4f6; font-weight: bold; padding: 8px;">
                            {{ $category }}
                        </td>
                    </tr>
                    @foreach($categoryParticipants[$category] as $participant)
                        <tr>
                            <td>{{ $counter++ }}</td>
                            <td>{{ $participant->name }}</td>
                            <td>{{ $participant->position }}</td>
                            <td>{{ $participant->office_agency }}</td>
                            <td>{{ $participant->sex }}</td>
                            <td></td>
                        </tr>
                    @endforeach
                @endif
            @endforeach

            @php
        $blankRowsNeeded = max(0, 160 - $totalParticipants);
        @endphp

        @for ($i = 0; $i < $blankRowsNeeded; $i++)
            <tr>
                <td>{{ $counter++ }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endfor
        </tbody>
    </table>
<button class="print-btn" onclick="window.print()">Print</button>
    <div class="print-footer">
       
    </div>

</body>
</html>