
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Riwayat Absensi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 5px;
            font-size: 20px;
        }

        .header p {
            margin: 4px;
            color: #666;
        }

        .employee-info {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #f1f2f6;
            font-size: 11px;
        }

        .footer {
            margin-top: 30px;
            color: #666;
            font-size: 10px;
            text-align: right;
        }

        .actions {
            margin-bottom: 20px;
        }

        button {
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            background: #6259CA;
            color: white;
            cursor: pointer;
        }

        @media print {
            .actions {
                display: none;
            }

            body {
                margin: 10mm;
            }
        }
    </style>
</head>

<body>

    <div class="actions">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h1>LAPORAN RIWAYAT ABSENSI</h1>
        <p>STAFFO - Human Resource Information System</p>
        <p>PT Nusa Karya Digital</p>
    </div>

    <div class="employee-info">
        <strong>Nama Karyawan:</strong> {{ $employee->full_name }}<br>
        <strong>Kode Karyawan:</strong> {{ $employee->employee_code }}<br>
        <strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Durasi (Menit)</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($attendances as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->attendance_date?->format('d-m-Y') }}</td>
                    <td>{{ $item->check_in?->format('H:i') ?? '-' }}</td>
                    <td>{{ $item->check_out?->format('H:i') ?? '-' }}</td>
                    <td>{{ $item->work_duration ?? '-' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">
                        Tidak ada data absensi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui sistem STAFFO.
    </div>

</body>
</html>
