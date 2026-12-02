<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PayslipController extends Controller
{
    /**
     * Memastikan pengguna adalah karyawan
     * dan memiliki profil Employee yang terhubung.
     */
    private function getEmployee()
    {
        abort_unless(
            Auth::user()->role?->slug === 'employee',
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );

        $employee = Auth::user()->employee;

        abort_unless(
            $employee,
            403,
            'Akun kamu belum terhubung dengan profil karyawan.'
        );

        return $employee;
    }

    /**
     * Daftar slip gaji milik karyawan yang sedang login.
     */
    public function index()
    {
        $employee = $this->getEmployee();

        $payslips = Payroll::with('payrollPeriod')
            ->where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'paid'])
            ->whereHas('payrollPeriod', function ($query) {
                $query->whereIn('status', ['approved', 'paid']);
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('employee.payslips.index', compact(
            'employee',
            'payslips'
        ));
    }

    /**
     * Detail slip gaji.
     */
    public function show(Payroll $payroll)
    {
        $employee = $this->getEmployee();

        $payslip = Payroll::with([
            'payrollPeriod',
            'employee.department',
            'employee.position',
            'details.salaryComponent',
        ])
            ->where('id', $payroll->id)
            ->where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'paid'])
            ->whereHas('payrollPeriod', function ($query) {
                $query->whereIn('status', ['approved', 'paid']);
            })
            ->firstOrFail();

        $earnings = $payslip->details
            ->where('type', 'earning');

        $deductions = $payslip->details
            ->where('type', 'deduction');

        return view('employee.payslips.show', compact(
            'employee',
            'payslip',
            'earnings',
            'deductions'
        ));
    }

    /**
     * Download slip gaji dalam format PDF.
     */
    public function download(Payroll $payroll)
    {
        $employee = $this->getEmployee();

        $payslip = Payroll::with([
            'payrollPeriod',
            'employee.department',
            'employee.position',
            'details.salaryComponent',
        ])
            ->where('id', $payroll->id)
            ->where('employee_id', $employee->id)
            ->whereIn('status', ['approved', 'paid'])
            ->whereHas('payrollPeriod', function ($query) {
                $query->whereIn('status', ['approved', 'paid']);
            })
            ->firstOrFail();

        $earnings = $payslip->details
            ->where('type', 'earning');

        $deductions = $payslip->details
            ->where('type', 'deduction');

        $pdf = Pdf::loadView('employee.payslips.pdf', compact(
            'employee',
            'payslip',
            'earnings',
            'deductions'
        ));

        $pdf->setPaper('A4', 'portrait');

        $periodName = str_replace(
            ['/', '\\', ' '],
            ['-', '-', '_'],
            $payslip->payrollPeriod?->name ?? 'Payroll'
        );

        return $pdf->download(
            'Slip_Gaji_' . $periodName . '.pdf'
        );
    }
}