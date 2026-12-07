<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { margin-bottom: 5px; }
        .meta { margin-bottom: 15px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h2 style="text-align: center;">Attendance Report</h2>

    <div class="border rounded p-3 mb-3 bg-light text-center" style="text-align: center;">
        <h5 class="mb-1 text-danger fw-bold">
            Attendance Report for Employee: {{ $employee->pin }}
        </h5>

        <div class="text-muted small mb-2">
            Al Shahin Human Resources Management Syste
        </div>

        <div class="fw-semibold small mb-1">
            Print Date: {{ now()->format('Y-m-d') }} -- Print Time: {{ now()->format('H:i:s') }}
        </div>

        @if(request('start_date') && request('end_date'))
            <div class="fw-semibold small">
                Report From: {{ request('start_date') }} -- To: {{ request('end_date') }}
            </div>
        @endif
    </div>
    <br>

    <style>
    @page {
        margin: 18px 20px;
    }
    body {
        font-family: DejaVu Sans, sans-serif;
        margin: 0;
        padding: 0;
    }
    .report-header {
        margin-bottom: 10px;
        line-height: 1.3;
    }
    .report-header h2,
    .report-header p {
        margin: 0 0 3px 0;
    }
</style>

<table style="width: 100%; border-collapse: collapse; font-size: 10px; line-height: 1.48;">
    <thead>
        <tr>
            <th style="border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;"></th>
            <th colspan="4" style="text-align: center; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">First Shift</th>
            <th colspan="4" style="text-align: center; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Second Shift</th>
        </tr>
        <tr>
            <th style="width: 13%; white-space: nowrap; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Date</th>
            <th style="width: 13%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">In</th>
            <th style="width: 12%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Out</th>
            <th style="width: 9%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Delay</th>
            <th style="width: 11%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Over Time</th>
            <th style="width: 11%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">In</th>
            <th style="width: 10%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Out</th>
            <th style="width: 9%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Delay</th>
            <th style="width: 12%; border: 1px solid #ccc; padding: 4px 5px; background: #f4f4f4;">Over Time</th>
        </tr>
    </thead>
    <tbody>
        @forelse($report as $row)
            <tr>
                <td style="white-space: nowrap; border: 1px solid #ccc; padding: 4px 5px;">{{ $row->s_date }}</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">{{ $row->in }}</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">{{ $row->out }}</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">{{ $row->delay }}</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">{{ $row->over_time }}</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">-</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">-</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">00:00</td>
                <td style="border: 1px solid #ccc; padding: 4px 5px;">00:00</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center; border: 1px solid #ccc; padding: 8px;">No records found for this period.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</body>
</html>