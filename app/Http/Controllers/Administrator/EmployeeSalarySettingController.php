<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeSalaryComponent;
use App\Models\SalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmployeeSalarySettingController extends Controller
{
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->user()?->hasRole('administrator'),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Daftar karyawan.
     */
    public function index(Request $request)
    {
        $this->authorizeAdministrator();

        $search = $request->input('search');

        $employees = Employee::query()
            ->with(['department', 'position'])
            ->withCount('salaryComponents')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('administrator.salary-settings.index', compact(
            'employees',
            'search'
        ));
    }

    /**
     * Detail pengaturan gaji karyawan.
     */
    public function show(Employee $employee)
    {
        $this->authorizeAdministrator();

        $employee->load([
            'department',
            'position',
            'salaryComponents.salaryComponent',
        ]);

        $salaryComponents = SalaryComponent::query()
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $today = Carbon::today()->toDateString();

        $currentComponents = $employee->salaryComponents
            ->filter(function ($item) use ($today) {
                return $item->is_active
                    && $item->effective_date->toDateString() <= $today
                    && (
                        $item->end_date === null
                        || $item->end_date->toDateString() >= $today
                    );
            });

        $totalEarnings = $currentComponents
            ->filter(fn ($item) => $item->salaryComponent?->type === 'earning')
            ->sum('amount');

        $totalDeductions = $currentComponents
            ->filter(fn ($item) => $item->salaryComponent?->type === 'deduction')
            ->sum('amount');

        $netSalary = $totalEarnings - $totalDeductions;

        return view('administrator.salary-settings.show', compact(
            'employee',
            'salaryComponents',
            'currentComponents',
            'totalEarnings',
            'totalDeductions',
            'netSalary'
        ));
    }

    /**
     * Menambahkan komponen gaji karyawan.
     */
    public function store(Request $request, Employee $employee)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'salary_component_id' => [
                'required',
                'integer',
                'exists:salary_components,id',
            ],
            'amount' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],
            'effective_date' => [
                'required',
                'date',
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:effective_date',
            ],
        ], [
            'salary_component_id.required' => 'Komponen gaji wajib dipilih.',
            'salary_component_id.exists' => 'Komponen gaji tidak ditemukan.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'amount.min' => 'Nominal tidak boleh kurang dari nol.',
            'effective_date.required' => 'Tanggal mulai berlaku wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);

        $component = SalaryComponent::query()
            ->whereKey($validated['salary_component_id'])
            ->where('is_active', true)
            ->first();

        if (!$component) {
            return back()
                ->withInput()
                ->withErrors([
                    'salary_component_id' => 'Komponen gaji sudah tidak aktif.',
                ]);
        }

        $effectiveDate = Carbon::parse($validated['effective_date'])->toDateString();

        $endDate = isset($validated['end_date'])
            ? Carbon::parse($validated['end_date'])->toDateString()
            : null;

        /*
         * Mencegah periode komponen gaji yang tumpang tindih.
         */
        $hasOverlap = EmployeeSalaryComponent::query()
            ->where('employee_id', $employee->id)
            ->where('salary_component_id', $component->id)
            ->where(function ($query) use ($effectiveDate) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $effectiveDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('effective_date', '<=', $endDate);
            })
            ->exists();

        if ($hasOverlap) {
            return back()
                ->withInput()
                ->withErrors([
                    'salary_component_id' =>
                        'Komponen ini sudah memiliki periode yang bertabrakan. Akhiri periode sebelumnya terlebih dahulu.',
                ]);
        }

        DB::transaction(function () use (
            $employee,
            $component,
            $validated,
            $effectiveDate,
            $endDate
        ) {
            EmployeeSalaryComponent::create([
                'employee_id' => $employee->id,
                'salary_component_id' => $component->id,
                'amount' => $validated['amount'],
                'effective_date' => $effectiveDate,
                'end_date' => $endDate,
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('administrator.salary-settings.show', $employee->id)
            ->with('success', 'Komponen gaji karyawan berhasil ditambahkan.');
    }

    /**
     * Mengakhiri masa berlaku komponen gaji.
     */
    public function end(Request $request, Employee $employee, EmployeeSalaryComponent $salarySetting)
    {
        $this->authorizeAdministrator();

        abort_unless(
            $salarySetting->employee_id === $employee->id,
            404
        );

        $validated = $request->validate([
            'end_date' => [
                'required',
                'date',
                'after_or_equal:' . $salarySetting->effective_date->toDateString(),
            ],
        ], [
            'end_date.required' => 'Tanggal berakhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);

        if (
            $salarySetting->end_date !== null
            && $salarySetting->end_date->toDateString() !== $validated['end_date']
        ) {
            return back()->withErrors([
                'end_date' => 'Komponen ini sudah memiliki tanggal berakhir.',
            ]);
        }

        $salarySetting->update([
            'end_date' => $validated['end_date'],
            'is_active' => Carbon::parse($validated['end_date'])->isFuture()
                || Carbon::parse($validated['end_date'])->isToday(),
        ]);

        return redirect()
            ->route('administrator.salary-settings.show', $employee->id)
            ->with('success', 'Masa berlaku komponen gaji berhasil diperbarui.');
    }
}