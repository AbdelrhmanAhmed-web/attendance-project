<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Salary Report - {{ $employee->pin }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #222; }
        h2 { text-align: center; margin-bottom: 6px; }
        .meta { text-align: center; margin-bottom: 18px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        .total-row { font-weight: bold; background: #fafafa; }
    </style>
</head>
<body>
    <h2>Salary Report</h2>
    <div class="meta">
        Employee: <strong>{{ $employee->pin }}</strong> |
        Base Salary: <strong>{{ $employee->salary }} SR</strong><br>
        From: <strong>{{ $startDate }}</strong> -- To: <strong>{{ $endDate }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>Hourly Pay</th>
                <td>{{ $hour_salary }} SR</td>
            </tr>
            <tr>
                <th>Total Delay</th>
                <td>{{ $total_deduction }} hour/s</td>
            </tr>
            <tr>
                <th>Total Over Time</th>
                <td>{{ $total_over_time }} hour/s</td>
            </tr>
            <tr>
                <th>Earned Over Time</th>
                <td>{{ $earnd_over_time }} SR</td>
            </tr>
            <tr>
                <th>Total Deduction</th>
                <td>{{ $total_deduction_amount }} SR</td>
            </tr>
            <tr>
                <th>Bonus %</th>
                <td>{{ $bouns_percent }}%</td>
            </tr>
            <tr>
                <th>Bonus Amount</th>
                <td>{{ $bouns_amount }} SR</td>
            </tr>
            <tr class="total-row">
                <td colspan="2">Total Salary: {{ $total_salary_after_every_thing }} SR</td>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</body>
</html>