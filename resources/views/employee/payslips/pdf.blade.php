<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Slip Gaji - {{ $employee->full_name }}</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.5;
        }

        .header {
            border-bottom: 2px solid #334155;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .company {
            font-size: 19px;
            font-weight: bold;
            color: #1e293b;
        }

        .subtitle {
            color: #64748b;
            font-size: 10px;
        }

        h2 {
            font-size: 16px;
            margin-bottom: 3px;
        }

        h3 {
            font-size: 12px;
            margin-bottom: 10px;
            color: #334155;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .employee-info td {
            width: 50%;
            padding: 6px 4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .label {
            color: #64748b;
            font-size: 9px;
        }

        .value {
            font-weight: bold;
        }

        .section {
            margin-top: 22px;
        }

        .detail-table th {
            background: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 9px 7px;
            font-size: 9px;
        }

        .detail-table td {
            padding: 8px 7px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .right {
            text-align: right !important;
        }

        .summary {
            margin-top: 20px;
            width: 55%;
            margin-left: auto;
        }

        .summary td {
            padding: 7px;
            border-bottom: 1px solid #e2e8f0;
        }

        .net-salary {
            margin-top: 15px;
            padding: 14px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
        }

        .net-salary .amount {
            font-size: 20px;
            font-weight: bold;
            color: #3730a3;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            background: #dcfce7;
            color: #166534;
            font-size: 9px;
        }

        .footer {
            margin-top: 35px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">

        <div class="company">
            NEXHRIS
        </div>

        <div class="subtitle">
            Human Resource Information System
        </div>

        <div style="margin-top: 20px;">

            <h2>SLIP GAJI KARYAWAN</h2>

            <div class="subtitle">
                {{ $payslip->payrollPeriod?->name ?? '-' }}
            </div>

            <div style="margin-top: 8px;">
                <span class="status">
                    {{ strtoupper($payslip->status) }}
                </span>
            </div>

        </div>

    </div>


    <div class="section">

        <h3>INFORMASI KARYAWAN</h3>

        <table class="employee-info">

            <tr>
                <td>
                    <div class="label">Nama Karyawan</div>
                    <div class="value">{{ $employee->full_name }}</div>
                </td>

                <td>
                    <div class="label">Kode Karyawan</div>
                    <div class="value">{{ $employee->employee_code }}</div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="label">Departemen</div>
                    <div class="value">
                        {{ $employee->department?->name ?? '-' }}
                    </div>
                </td>

                <td>
                    <div class="label">Jabatan</div>
                    <div class="value">
                        {{ $employee->position?->name ?? '-' }}
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="label">Periode Mulai</div>
                    <div class="value">
                        {{ $payslip->payrollPeriod?->start_date?->translatedFormat('d F Y') ?? '-' }}
                    </div>
                </td>

                <td>
                    <div class="label">Periode Akhir</div>
                    <div class="value">
                        {{ $payslip->payrollPeriod?->end_date?->translatedFormat('d F Y') ?? '-' }}
                    </div>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <div class="label">Tanggal Pembayaran</div>
                    <div class="value">
                        {{ $payslip->payrollPeriod?->payment_date?->translatedFormat('d F Y') ?? '-' }}
                    </div>
                </td>
            </tr>

        </table>

    </div>


    <div class="section">

        <h3>RINCIAN PENDAPATAN</h3>

        <table class="detail-table">

            <thead>
                <tr>
                    <th>Komponen</th>
                    <th>Keterangan</th>
                    <th class="right">Nominal</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($earnings as $detail)

                    <tr>
                        <td>{{ $detail->component_name }}</td>

                        <td>{{ $detail->description ?: '-' }}</td>

                        <td class="right">
                            Rp {{ number_format((float) $detail->amount, 0, ',', '.') }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3">Tidak ada rincian pendapatan.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="section">

        <h3>RINCIAN POTONGAN</h3>

        <table class="detail-table">

            <thead>
                <tr>
                    <th>Komponen</th>
                    <th>Keterangan</th>
                    <th class="right">Nominal</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($deductions as $detail)

                    <tr>
                        <td>{{ $detail->component_name }}</td>

                        <td>{{ $detail->description ?: '-' }}</td>

                        <td class="right">
                            Rp {{ number_format((float) $detail->amount, 0, ',', '.') }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3">Tidak ada potongan.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <div class="section">

        <h3>RINGKASAN GAJI</h3>

        <table class="summary">

            <tr>
                <td>Gaji Pokok</td>
                <td class="right">
                    Rp {{ number_format((float) $payslip->basic_salary, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Total Pendapatan Tambahan</td>
                <td class="right">
                    Rp {{ number_format((float) $payslip->total_earnings, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Total Potongan</td>
                <td class="right">
                    Rp {{ number_format((float) $payslip->total_deductions, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td><strong>Gaji Kotor</strong></td>
                <td class="right">
                    <strong>
                        Rp {{ number_format((float) $payslip->gross_salary, 0, ',', '.') }}
                    </strong>
                </td>
            </tr>

        </table>

        <div class="net-salary">

            <div>Total Gaji Bersih</div>

            <div class="amount">
                Rp {{ number_format((float) $payslip->net_salary, 0, ',', '.') }}
            </div>

        </div>

    </div>


    <div class="footer">
        Dokumen ini diterbitkan secara elektronik oleh sistem NEXHRIS.
        <br>
        Dicetak pada {{ now()->translatedFormat('d F Y H:i') }}.
    </div>

</body>
</html>