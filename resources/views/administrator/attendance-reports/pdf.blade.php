
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1e293b;
        }

        .header {
            border-bottom: 2px solid #334155;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .company {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 10px;
            color: #64748b;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .period {
            color: #64748b;
            font-size: 9px;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 5px;
        }

        .summary td {
            width: 20%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .summary-label {
            font-size: 8px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 17px;
            font-weight: bold;
            color: #0f172a;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        table.attendance {
            width: 100%;
            border-collapse: collapse;
        }

        table.attendance th {
            background-color: #1e293b;
            color: #ffffff;
            padding: 8px 5px;
            text-align: left;
            font-size: 8px;
            border: 1px solid #1e293b;
        }

        table.attendance td {
            padding: 7px 5px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
        }

        table.attendance tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center {
            text-align: center;
        }

        .status {
            font-weight: bold;
        }

        .present {
            color: #15803d;
        }

        .late {
            color: #b45309;
        }

        .absent {
            color: #dc2626;
        }

        .incomplete {
            color: #7c3aed;
        }

        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #64748b;
            text-align: center;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="company">PT Nusa Karya Digital</div>
        <div class="subtitle">
            Human Resource Information System
        </div>

        <div class="report-title">
            ATTENDANCE REPORT
        </div>

        <div class="period">
            Reporting Period:
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
            -
            {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        </div>
    </div>

    {{-- SUMMARY --}}
    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Records</div>
                <div class="summary-value">{{ $summary['total'] }}</div>
            </td>

            <td>
                <div class="summary-label">Present</div>
                <div class="summary-value">{{ $summary['present'] }}</div>
            </td>

            <td>
                <div class="summary-label">Late</div>
                <div class="summary-value">{{ $summary['late'] }}</div>
            </td>

            <td>
                <div class="summary-label">Absent</div>
                <div class="summary-value">{{ $summary['absent'] }}</div>
            </td>

            <td>
                <div class="summary-label">Incomplete</div>
                <div class="summary-value">{{ $summary['incomplete'] }}</div>
            </td>
        </tr>
    </table>

    {{-- ATTENDANCE TABLE --}}
    <div class="section-title">
        Attendance Details
    </div>

    <table class="attendance">
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="10%">Employee Code</th>
                <th width="17%">Employee Name</th>
                <th width="13%">Department</th>
                <th width="10%">Date</th>
                <th width="8%">Check In</th>
                <th width="8%">Check Out</th>
                <th width="10%">Duration</th>
                <th width="9%">Status</th>
                <th width="12%">Notes</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($attendances as $index => $attendance)
                @php
                    $status = $attendance->status;
                    $statusClass = match ($status) {
                        'present' => 'present',
                        'late' => 'late',
                        'absent' => 'absent',
                        'incomplete' => 'incomplete',
                        default => '',
                    };
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>

                    <td>
                        {{ $attendance->employee?->employee_code ?? '-' }}
                    </td>

                    <td>
                        {{ $attendance->employee?->full_name ?? 'Employee Deleted' }}
                    </td>

                    <td>
                        {{ $attendance->employee?->department?->name ?? '-' }}
                    </td>

                    <td>
                        {{ $attendance->attendance_date?->format('d/m/Y') ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $attendance->check_in?->format('H:i') ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $attendance->check_out?->format('H:i') ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $attendance->work_duration ?? 0 }} min
                    </td>

                    <td class="status {{ $statusClass }}">
                        {{ ucfirst($status) }}
                    </td>

                    <td>
                        {{ $attendance->notes ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">
                        No attendance records found for this period.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        PT Nusa Karya Digital |
        Generated on {{ now()->format('d M Y H:i') }} |
        Confidential HR Document
    </div>

</body>
</html>
