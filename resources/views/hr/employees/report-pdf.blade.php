<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Karyawan</title>

    @php
        /*
         * Palet: navy #11152B | ungu #6259CA | bg #F2F4F9 | coral #F16D75 | hijau #22C03C
         * Catatan: CSS di bawah sengaja memakai tabel & properti sederhana agar aman dirender DomPDF
         * (tanpa flex/grid/variabel CSS/shadow).
         */

        $typeLabels = [
            'permanent'  => 'Tetap',
            'contract'   => 'Kontrak',
            'internship' => 'Magang',
        ];

        $statusLabels = [
            'active'     => 'Aktif',
            'inactive'   => 'Nonaktif',
            'resigned'   => 'Resign',
            'terminated' => 'Terminasi',
        ];

        $statusBadge = [
            'active'     => 'b-green',
            'inactive'   => 'b-gray',
            'resigned'   => 'b-purple',
            'terminated' => 'b-coral',
        ];

        $pct = fn ($n) => $totalEmployees > 0 ? round($n / $totalEmployees * 100) : 0;

        // Ringkasan
        $summary = [
            ['label' => 'Total Karyawan', 'value' => $totalEmployees,      'color' => '#6259CA', 'pct' => null],
            ['label' => 'Aktif',          'value' => $activeEmployees,     'color' => '#22C03C', 'pct' => $pct($activeEmployees)],
            ['label' => 'Nonaktif',       'value' => $inactiveEmployees,   'color' => '#8A90AE', 'pct' => $pct($inactiveEmployees)],
            ['label' => 'Resign',         'value' => $resignedEmployees,   'color' => '#A69FFF', 'pct' => $pct($resignedEmployees)],
            ['label' => 'Terminasi',      'value' => $terminatedEmployees, 'color' => '#F16D75', 'pct' => $pct($terminatedEmployees)],
        ];

        // Filter yang sedang aktif (ditampilkan di info laporan)
        $filters = [];

        if (request('search')) {
            $filters[] = 'Pencarian: "' . e(request('search')) . '"';
        }

        if (request('department')) {
            $deptName = \App\Models\Department::find(request('department'))?->name;
            if ($deptName) {
                $filters[] = 'Departemen: ' . e($deptName);
            }
        }

        if (request('status') && isset($statusLabels[request('status')])) {
            $filters[] = 'Status: ' . $statusLabels[request('status')];
        }

        if (request('employment_type') && isset($typeLabels[request('employment_type')])) {
            $filters[] = 'Tipe: ' . $typeLabels[request('employment_type')];
        }

        $filterText = $filters ? implode('  •  ', $filters) : 'Semua data (tanpa filter)';
    @endphp

    <style>
        @page {
            size: A4 landscape;
            margin: 28px 32px 60px 32px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #11152B;
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
        }

        /* ---------- Header ---------- */
        .head {
            width: 100%;
            border-bottom: 3px solid #6259CA;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .head td {
            vertical-align: middle;
        }

        .mark {
            width: 38px;
            height: 38px;
            background: #6259CA;
            color: #ffffff;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        .brand-name {
            padding-left: 10px;
        }

        .brand-name .company {
            font-size: 15px;
            font-weight: bold;
            color: #11152B;
            letter-spacing: 0.5px;
        }

        .brand-name .system {
            margin-top: 3px;
            font-size: 8.5px;
            color: #7B80A0;
        }

        .doc {
            text-align: right;
        }

        .doc .doc-label {
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #6259CA;
            text-transform: uppercase;
        }

        .doc .doc-title {
            margin-top: 3px;
            font-size: 17px;
            font-weight: bold;
            color: #11152B;
        }

        /* ---------- Info laporan ---------- */
        .info {
            width: 100%;
            background: #F2F4F9;
            margin-bottom: 16px;
        }

        .info td {
            padding: 9px 12px;
            vertical-align: top;
        }

        .info .k {
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #7B80A0;
        }

        .info .v {
            margin-top: 3px;
            font-size: 9.5px;
            font-weight: bold;
            color: #11152B;
        }

        /* ---------- Ringkasan ---------- */
        .section-title {
            margin: 0 0 8px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #11152B;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 18px -8px;
        }

        .summary td {
            width: 20%;
            padding: 10px 12px 11px;
            background: #ffffff;
            border: 1px solid #E3E6F1;
            vertical-align: top;
        }

        .summary .lbl {
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #7B80A0;
        }

        .summary .num {
            margin-top: 5px;
            font-size: 22px;
            font-weight: bold;
            color: #11152B;
        }

        .summary .sub {
            margin-top: 3px;
            font-size: 8px;
            color: #9AA0BC;
        }

        /* ---------- Tabel karyawan ---------- */
        .employee-table {
            width: 100%;
        }

        .employee-table th {
            background: #11152B;
            color: #ffffff;
            padding: 8px 7px;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            text-align: left;
        }

        .employee-table td {
            padding: 7px 7px;
            border-bottom: 1px solid #E8EAF3;
            vertical-align: middle;
        }

        .employee-table tr {
            page-break-inside: avoid;
        }

        .employee-table tr.alt td {
            background: #F7F8FC;
        }

        .center {
            text-align: center !important;
        }

        .no {
            color: #9AA0BC;
            text-align: center;
        }

        .name {
            font-weight: bold;
            color: #11152B;
        }

        .email {
            margin-top: 2px;
            font-size: 7.5px;
            color: #7B80A0;
        }

        .code {
            color: #6259CA;
            font-weight: bold;
        }

        .muted {
            color: #5B6082;
        }

        /* ---------- Badge status ---------- */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            font-size: 7.5px;
            font-weight: bold;
        }

        .b-green  { background: #E4F7E7; color: #1E9E32; }
        .b-gray   { background: #ECEDF3; color: #5B6082; }
        .b-purple { background: #ECEAFA; color: #6259CA; }
        .b-coral  { background: #FDE8EA; color: #E04855; }

        .type {
            display: inline-block;
            padding: 3px 8px;
            font-size: 7.5px;
            font-weight: bold;
            background: #F2F4F9;
            color: #5B6082;
        }

        .empty {
            padding: 28px;
            text-align: center;
            color: #7B80A0;
        }

        /* ---------- Footer (di setiap halaman) ---------- */
        .footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -38px;
            height: 26px;
            border-top: 1px solid #E3E6F1;
            padding-top: 7px;
            font-size: 7.5px;
            color: #7B80A0;
        }

        .footer table {
            width: 100%;
        }

        .footer td.r {
            text-align: right;
        }

        .pagenum:before {
            content: counter(page);
        }
    </style>
</head>

<body>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">
        <table>
            <tr>
                <td>Dokumen ini dibuat secara otomatis melalui sistem STAFFO &bull; PT Nusa Karya Digital</td>
                <td class="r">Dicetak {{ now()->translatedFormat('d F Y, H:i') }} &nbsp;|&nbsp; Halaman <span class="pagenum"></span></td>
            </tr>
        </table>
    </div>

    {{-- ================= HEADER ================= --}}
    <table class="head">
        <tr>
            <td style="width: 60%;">
                <table>
                    <tr>
                        <td class="mark">S</td>
                        <td class="brand-name">
                            <div class="company">PT NUSA KARYA DIGITAL</div>
                            <div class="system">STAFFO &mdash; Human Resource Information System</div>
                        </td>
                    </tr>
                </table>
            </td>

            <td class="doc" style="width: 40%;">
                <div class="doc-label">Laporan</div>
                <div class="doc-title">Data Karyawan</div>
            </td>
        </tr>
    </table>

    {{-- ================= INFO LAPORAN ================= --}}
    <table class="info">
        <tr>
            <td style="width: 22%;">
                <div class="k">Tanggal Cetak</div>
                <div class="v">{{ now()->translatedFormat('d F Y, H:i') }}</div>
            </td>

            <td style="width: 22%;">
                <div class="k">Jumlah Data</div>
                <div class="v">
                    {{ number_format($employees->count()) }} dari {{ number_format($totalEmployees) }} karyawan
                </div>
            </td>

            <td style="width: 56%;">
                <div class="k">Filter Aktif</div>
                <div class="v">{!! $filterText !!}</div>
            </td>
        </tr>
    </table>

    {{-- ================= RINGKASAN ================= --}}
    <div class="section-title">Ringkasan Data Karyawan</div>

    <table class="summary">
        <tr>
            @foreach ($summary as $s)
                <td style="border-top: 3px solid {{ $s['color'] }};">
                    <div class="lbl">{{ $s['label'] }}</div>
                    <div class="num">{{ number_format($s['value']) }}</div>
                    <div class="sub">
                        @if (is_null($s['pct']))
                            seluruh karyawan
                        @else
                            {{ $s['pct'] }}% dari total
                        @endif
                    </div>
                </td>
            @endforeach
        </tr>
    </table>

    {{-- ================= DAFTAR KARYAWAN ================= --}}
    <div class="section-title">Daftar Karyawan</div>

    <table class="employee-table">
        <thead>
            <tr>
                <th class="center" style="width: 4%;">No</th>
                <th style="width: 22%;">Nama Karyawan</th>
                <th style="width: 11%;">Kode</th>
                <th style="width: 14%;">Departemen</th>
                <th style="width: 15%;">Posisi</th>
                <th style="width: 10%;">Tipe</th>
                <th style="width: 12%;">Bergabung</th>
                <th class="center" style="width: 12%;">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($employees as $index => $employee)
                <tr class="{{ $loop->even ? 'alt' : '' }}">

                    <td class="no">{{ $index + 1 }}</td>

                    <td>
                        <div class="name">{{ $employee->full_name }}</div>
                        @if ($employee->email)
                            <div class="email">{{ $employee->email }}</div>
                        @endif
                    </td>

                    <td class="code">{{ $employee->employee_code }}</td>

                    <td class="muted">{{ $employee->department->name ?? '-' }}</td>

                    <td class="muted">{{ $employee->position->name ?? '-' }}</td>

                    <td>
                        @if (isset($typeLabels[$employee->employment_type]))
                            <span class="type">{{ $typeLabels[$employee->employment_type] }}</span>
                        @else
                            -
                        @endif
                    </td>

                    <td class="muted">
                        {{ $employee->hire_date?->translatedFormat('d M Y') ?? '-' }}
                    </td>

                    <td class="center">
                        @if (isset($statusLabels[$employee->employment_status]))
                            <span class="badge {{ $statusBadge[$employee->employment_status] ?? 'b-gray' }}">
                                {{ $statusLabels[$employee->employment_status] }}
                            </span>
                        @else
                            -
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Tidak ada data karyawan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>