
<!DOCTYPE html>
<html>
<head>
    <title>Attendance List - {{ $activity->activity }}</title>
    <style>
        @page {
            margin: 2.5cm 1.5cm;
        }
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            font-size: 12pt;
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
    </style>
</head>
<body>
    <div class="header">
        
        <div class="info">
            <strong>{{ $activity->activity }}</strong><br/>
            Date: {{ \Carbon\Carbon::parse($activity->date)->format('F j, Y g:i A') }}<br/>
            Location: {{ $activity->location }}
        </div>
        <h1>Attendance Sheet</h1>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">#</th>
                <th>Name</th>
                <th>Position</th>
                <th>Agency</th>
                <th style="width: 50px;">Gender</th>                
                <th style="width: 120px;">Signature</th>
            </tr>
        </thead>
        <tbody>
            @foreach($participants as $index => $participant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->position }}</td>
                    <td>{{ $participant->office_agency }}</td>                    
                    <td>{{ $participant->sex }}</td>                    
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="print-footer">
        Printed: {{ now()->format('F j, Y g:i A') }}
    </div>
</body>
</html>