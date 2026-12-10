<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container d-flex align-items-center">

            <div class="d-flex align-items-center gap-3">
                <form action="{{ route('employees.index') }}" method="GET" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">🔙</button>
                </form>

                <p class="navbar-brand mb-0">Employee: {{$employee->pin}}</p>
            </div>

            <div class="d-flex gap-2 ms-auto">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="alert alert-info text-center">Choose a start date and an end date, then press Submit to view the report.</div>
        <form method="POST" action="{{ route('report_date', $employee->pin) }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label for="start_date" class="form-label">Start date</label>
                <input type="date" class="form-control" id="start_date" name="start_date"
                        value="{{ request('start_date') }}">
            </div>

            <div class="col-md-3">
                <label for="end_date" class="form-label">End date</label>
                <input type="date" class="form-control" id="end_date" name="end_date"
                        value="{{ request('end_date') }}">
            </div>

            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('employees_report', $employee->pin) }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
    @endif

    @isset($report)

    <a href="{{ route('employee_report_pdf', [
        'employee' => $employee->pin,
        'start_date' => request('start_date'),
        'end_date' => request('end_date'),
        ]) }}"
        target="_blank" class="btn btn-danger btn-sm">
    Download ad PDF
    </a>


    <a href="{{route('salary_report',[
        'employee' => $employee->pin,
        'start_date' => request('start_date'),
        'end_date' => request('end_date'),
    ])}}" target="_blank" class="btn btn-danger btn-sm">Salary Report</a>

    <a href="{{route('export_excel',['employee' => $employee->pin,
        'start_date' => request('start_date'),
        'end_date' => request('end_date'),
    ])}}" target="_blanl" class="btn btn-danger btn-sm" >Download as Excel</a>

    <div class="border rounded p-3 mb-3 bg-light text-center">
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

    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th>Date</th>
                <th>In</th>
                <th>Out</th>
                <th>Delay</th>
                <th>Over Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report as $row)
                <tr>
                    <td>{{ $row->s_date }}</td>
                    <td>{{ $row->in }}</td>
                    <td>{{ $row->out }}</td>
                    <td>{{ $row->delay }}</td>
                    <td>{{ $row->over_time }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No punches available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endisset
</body>
</html>