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

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('employees.index') }}" class="row g-3 align-items-end">
                    {{-- <input type="hidden" name="search" value="{{ $search }}"> --}}
                    <div class="col-md-3">
                        <label class="form-label">Start date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <input type="text" name="search" value="{{ $search }}" class="form-control mb-3"
                placeholder="Search by PIN Number..." form="">

        <div id="employees-table">
            @php $hasDates = request('start_date') && request('end_date'); @endphp
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Employees List</span>
                    <span class="badge bg-secondary">Total: {{ $employees->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>PIN</th>
                                <th>Employee Name</th>
                                <th>Report</th>
                                <th>PDF</th>
                                <th>Excel</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $employee->pin }}</td>
                                    <td>{{ $employee->name ?? 'Unknown' }}</td>
                                    <td>
                                        <a href="{{ route('employees_report', $employee->pin) }}"
                                            class="btn btn-sm btn-outline-primary">View Report</a>
                                    </td>
                                    <td>
                                        @if($hasDates)
                                            <a href="{{ route('employee_report_pdf', [
                                                'employee' => $employee->pin,
                                                'start_date' => request('start_date'),
                                                'end_date' => request('end_date'),
                                            ]) }}" target="_blank" class="btn btn-danger btn-sm">Download PDF</a>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Download PDF</button>
                                        @endif
                                    </td>
                                    <td>
                                        @if($hasDates)
                                            <a href="{{ route('export_excel', [
                                                'employee' => $employee->pin,
                                                'start_date' => request('start_date'),
                                                'end_date' => request('end_date'),
                                            ]) }}" target="_blank" class="btn btn-success btn-sm">Download Excel</a>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>Download Excel</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No employees found yet.</td>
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