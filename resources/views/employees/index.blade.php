<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees & Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <p class="navbar-brand" >Attendance System</p>

            <div class="d-flex gap-2">
                <a href="{{route('upload_file')}}" target="_blank"><button type="button" class="btn btn-primary btn-sm" >Upload</button></a>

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

    <form method="GET" action="{{ route('employees.index') }}" class="row g-2 mb-3 justify-content-center" >
        <div class="col-md-6">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search by PIN Number..." >
        </div>
    </form>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div id="employees-table">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="text-align:center;">Employees List</span>
                    <span class="badge bg-secondary">Total: {{ $employees->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>ID</th>
                                <th>Employee Name</th>
                                <th>Employee Report</th>
                                <th>Download As PDF</th>
                                <th>Download As Excel</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $employee->pin }}</td>
                                    <td>{{ $employee->name??'Unknown' }}</td>
                                    <td>
                                        <a href="{{route('employees_report',$employee->pin)}}" class="btn btn-sm btn-outline-primary">View Report</a>
                                    </td> 
                                    <td>
                                        <a href="{{ route('employee_report_pdf', [
                                            'employee' => $employee->pin,
                                            'start_date' => request('start_date'),
                                            'end_date' => request('end_date'),
                                            ]) }}"
                                            target="_blank" class="btn btn-danger btn-sm">
                                        Download ad PDF
                                        </a>
                                    </td> 
                                    <td>
                                        <a href="{{route('export_excel',['employee' => $employee->pin,
                                            'start_date' => request('start_date'),
                                            'end_date' => request('end_date'),
                                        ])}}" target="_blanl" class="btn btn-danger btn-sm" >Download as Excel</a>
                                    </td>                              
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No employees found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script>
        const searchInput = document.querySelector('input[name="search"]');
        const employeesTable = document.getElementById('employees-table');
        let searchTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                const query = searchInput.value.trim();
                const term = query.length >= 3 ? query : '';

                fetch("{{ route('employees.index') }}?search=" + encodeURIComponent(term))
                    .then(function (response) { return response.text(); })
                    .then(function (html) {
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        employeesTable.innerHTML = doc.getElementById('employees-table').innerHTML;
                    });
            }, 300);
        });
    </script>

</body>
</html>