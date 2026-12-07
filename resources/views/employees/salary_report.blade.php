<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container d-flex align-items-center">

            <div class="d-flex align-items-center gap-3">
                <form action="{{ route('report_date',$employee->pin) }}" method="GET" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">🔙</button>
                </form>

                <p class="navbar-brand mb-0">Employee: {{$employee->pin}}</p>
            </div>

            <button type="button" onclick="toggleBonusForm()" class="btn btn-warning gap-2">
                Add Bouns
            </button>
            <button type="button" onclick="toggleIncrementForm()" class="btn btn-info ms-2">
                Add Increment
            </button>

            <div class="d-flex gap-2 ms-auto">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <p class="navbar-brand mb-0 gap-2" style="text-align: center;"><strong> Base Salary: {{$employee->salary}} SR</strong></p>
    <p class="navbar-brand mb-0" style="text-align: center">From: {{$start_date}} -- To: {{$end_date}}</p>
    

    <div id="bonusFormBox" style="display: none; margin-top: 15px;">
        <form action="{{ route('add_bouns', $employee->pin) }}" method="POST">
            @csrf

            <label>Month</label>
            <select name="month" class="form-select d-inline-block w-auto" required>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ old('month', \Carbon\Carbon::parse($start_date)->month) == $m ? 'selected' : '' }}>
                        {{ $m }}
                    </option>
                @endfor
            </select>

            <label class="ms-2">Bouns%</label>
            <input type="number" name="bonus_percent" step="0.01" min="0" max="100" class="form-control d-inline-block w-auto" required>

            <button type="submit" class="btn btn-success ms-2">Submit</button>
        </form>
    </div>

    

    <div id="incrementFormBox" style="display: none; margin-top: 15px;">
        <form action="{{ route('add_increment', $employee->pin) }}" method="POST">
            @csrf
            <input type="hidden" name="start_date" value="{{ $start_date }}">
            <input type="hidden" name="end_date" value="{{ $end_date }}">

            <label>Increment %</label>
            <input type="number" name="increment_percent" step="0.01" min="0" max="100" class="form-control d-inline-block w-auto" required>

            <button type="submit" class="btn btn-success ms-2">Submit</button>
        </form>
    </div>

    <form action="{{ route('export_salary_pdf', $employee->pin) }}" method="GET" class="d-inline">
        <input type="hidden" name="start_date" value="{{ $start_date }}">
        <input type="hidden" name="end_date" value="{{ $end_date }}">
        <button type="submit" class="btn btn-primary">Download Salary PDF</button>
    </form>

    <form action="{{ route('salary_report_xcl', ['employee' => $employee->pin])  }}" method="GET" class="d-inline">
        <input type="hidden" name="start_date" value="{{ $start_date }}">
        <input type="hidden" name="end_date" value="{{ $end_date }}">
        <button type="submit" class="btn btn-primary">Download Salary Excel</button>
    </form>

    <table class="table table-striped mt-4">
        <thead>
            
            <tr>
                <th>Hourly Pay</th>
                <th>Total Delay</th>
                <th>Total Over Time</th>
                <th>Earnd Over Time</th>
                <th>Total Deduction amount</th>
                <th>Bouns</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <td>{{ $hour_salary }}</td>
                    <td>{{ $total_deduction }} hour/s</td>
                    <td>{{ $total_over_time }} hour/s</td>
                    <td>{{ $earnd_over_time }} SR</td>
                    <td>{{ $total_deduction_amount}} SR</td>
                    <td>{{ $bouns_percent ?? 0 }}%</td>
                </tr>
                <tr>
                    <td colspan="6" class="text-center text-muted"><strong> Total Salary: {{$total_salary_after_every_thing}} SR </strong> </td>
                </tr>
        </tbody>
    </table>

    <script>
        function toggleBonusForm() {
            const box = document.getElementById('bonusFormBox');
            box.style.display = (box.style.display === 'none') ? 'block' : 'none';
        }
        function toggleIncrementForm() {
            const box = document.getElementById('incrementFormBox');
            box.style.display = (box.style.display === 'none') ? 'block' : 'none';
        }
    </script>
</body>
</html>