<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AttendanceReportController extends Controller
{
    /**
     * Validasi filter laporan.
     */
    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'start_date' => [
                'nullable',
                'date',
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'department_id' => [
                'nullable',
                'exists:departments,id',
            ],
            'employee_id' => [
                'nullable',
                'exists:employees,id',
            ],
        ]);
    }

    /**
     * Membuat query laporan berdasarkan filter.
     */
    private function reportQuery(
        array $filters,
        string $startDate,
        string $endDate
    ) {
        $query = Attendance::with([
            'employee.department',
            'employee.position',
        ])
            ->whereBetween('attendance_date', [
                $startDate,
                $endDate,
            ]);

        if (!empty($filters['department_id'])) {
            $query->whereHas('employee', function ($employeeQuery) use ($filters) {
                $employeeQuery->where(
                    'department_id',
                    $filters['department_id']
                );
            });
        }

        if (!empty($filters['employee_id'])) {
            $query->where(
                'employee_id',
                $filters['employee_id']
            );
        }

        return $query;
    }

    /**
     * Menghitung ringkasan laporan.
     */
    private function reportSummary($query): array
    {
        return [
            'total' => (clone $query)->count(),

            'present' => (clone $query)
                ->where('status', 'present')
                ->count(),

            'late' => (clone $query)
                ->where('status', 'late')
                ->count(),

            'absent' => (clone $query)
                ->where('status', 'absent')
                ->count(),

            'incomplete' => (clone $query)
                ->where('status', 'incomplete')
                ->count(),
        ];
    }

    /**
     * Halaman laporan absensi.
     */
    public function index(Request $request)
    {
        $filters = $this->validateFilters($request);

        $startDate = $filters['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $filters['end_date']
            ?? now()->endOfMonth()->toDateString();

        $query = $this->reportQuery(
            $filters,
            $startDate,
            $endDate
        );

        $summary = $this->reportSummary($query);

        $attendances = $query
            ->latest('attendance_date')
            ->latest('check_in')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('name')
            ->get();

        $employees = Employee::where('employment_status', 'active')
            ->orderBy('full_name')
            ->get();

        return view(
            'administrator.attendance-reports.index',
            compact(
                'attendances',
                'summary',
                'departments',
                'employees',
                'startDate',
                'endDate'
            )
        );
    }

    /**
     * Export laporan absensi ke CSV.
     * Menggunakan delimiter titik koma agar kolom
     * terbaca terpisah di Microsoft Excel regional Indonesia.
     */
    public function exportCsv(Request $request)
    {
        $filters = $this->validateFilters($request);

        $startDate = $filters['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $filters['end_date']
            ?? now()->endOfMonth()->toDateString();

        $attendances = $this->reportQuery(
            $filters,
            $startDate,
            $endDate
        )
            ->latest('attendance_date')
            ->latest('check_in')
            ->get();

        $fileName = 'attendance-report-'
            . $startDate
            . '-'
            . $endDate
            . '.csv';

        $statusLabels = [
            'present' => 'Present',
            'late' => 'Late',
            'absent' => 'Absent',
            'incomplete' => 'Incomplete',
        ];

        return response()->streamDownload(
            function () use ($attendances, $statusLabels) {

                $output = fopen('php://output', 'w');

                // UTF-8 BOM agar karakter terbaca dengan benar di Excel.
                fwrite($output, "\xEF\xBB\xBF");

                // Header CSV menggunakan delimiter titik koma.
                fputcsv($output, [
                    'No',
                    'Employee Code',
                    'Employee Name',
                    'Department',
                    'Date',
                    'Check In',
                    'Check Out',
                    'Work Duration (Minutes)',
                    'Status',
                    'Notes',
                ], ';', '"', '\\');

                foreach ($attendances as $index => $attendance) {

                    fputcsv($output, [
                        $index + 1,
                        $attendance->employee?->employee_code ?? '-',
                        $attendance->employee?->full_name ?? 'Employee Deleted',
                        $attendance->employee?->department?->name ?? '-',
                        $attendance->attendance_date?->format('Y-m-d') ?? '-',
                        $attendance->check_in?->format('H:i') ?? '-',
                        $attendance->check_out?->format('H:i') ?? '-',
                        $attendance->work_duration ?? 0,
                        $statusLabels[$attendance->status]
                            ?? ucfirst($attendance->status),
                        $attendance->notes ?? '-',
                    ], ';', '"', '\\');
                }

                fclose($output);
            },
            $fileName,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]
        );
    }

    /**
     * Export laporan absensi ke PDF.
     */
    public function exportPdf(Request $request)
    {
        $filters = $this->validateFilters($request);

        $startDate = $filters['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $filters['end_date']
            ?? now()->endOfMonth()->toDateString();

        $query = $this->reportQuery(
            $filters,
            $startDate,
            $endDate
        );

        $summary = $this->reportSummary($query);

        $attendances = $query
            ->latest('attendance_date')
            ->latest('check_in')
            ->get();

        $pdf = Pdf::loadView(
            'administrator.attendance-reports.pdf',
            compact(
                'attendances',
                'summary',
                'startDate',
                'endDate'
            )
        )->setPaper('a4', 'landscape');

        $fileName = 'attendance-report-'
            . $startDate
            . '-'
            . $endDate
            . '.pdf';

        return $pdf->download($fileName);
    }
}
