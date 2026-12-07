<table>
    <tr>
        <td colspan="9" style="font-weight: bold; font-size: 14px; text-align: center;">
            Attendance Report for Employee: {{ $employee->pin }}
        </td>
    </tr>
    <tr>
        <td colspan="9" style="text-align: center;">
            Report From: {{ $startDate }} -- To: {{ $endDate }}
        </td>
    </tr>
    <tr></tr>

    <thead>
        <tr>
            <th style="background-color: #f4f4f4;"></th>
            <th colspan="4" style="background-color: #f4f4f4; text-align: center; font-weight: bold;">First Shift</th>
            <th colspan="4" style="background-color: #f4f4f4; text-align: center; font-weight: bold;">Second Shift</th>
        </tr>
        <tr>
            <th style="background-color: #f4f4f4; font-weight: bold;">Date</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">In</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">Out</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">Delay</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">Over Time</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">In</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">Out</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">Delay</th>
            <th style="background-color: #f4f4f4; font-weight: bold;">Over Time</th>
        </tr>
    </thead>
    <tbody>
        @forelse($report as $row)
            <tr>
                <td>{{ $row->s_date }}</td>
                <td>{{ $row->in }}</td>
                <td>{{ $row->out }}</td>
                <td>{{ $row->delay }}</td>
                <td>{{ $row->over_time }}</td>
                <td>-</td>
                <td>-</td>
                <td>00:00</td>
                <td>00:00</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align: center;">No records found for this period.</td>
            </tr>
        @endforelse
    </tbody>
</table>