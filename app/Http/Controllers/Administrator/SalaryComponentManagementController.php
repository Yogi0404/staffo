<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\SalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SalaryComponentManagementController extends Controller
{
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->hasRole('administrator'),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    public function index()
    {
        $this->authorizeAdministrator();

        $components = SalaryComponent::withCount('employeeSalaryComponents')
            ->orderByRaw("FIELD(type, 'earning', 'deduction')")
            ->orderBy('name')
            ->get();

        $totalComponents = SalaryComponent::count();
        $activeComponents = SalaryComponent::where('is_active', true)->count();
        $earningComponents = SalaryComponent::where('type', 'earning')->count();
        $deductionComponents = SalaryComponent::where('type', 'deduction')->count();

        return view('administrator.salary-components.index', compact(
            'components',
            'totalComponents',
            'activeComponents',
            'earningComponents',
            'deductionComponents'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        $request->merge([
            'code' => strtoupper(trim($request->code ?? '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash:ascii',
                'unique:salary_components,code',
            ],
            'type' => ['required', Rule::in(['earning', 'deduction'])],
            'calculation_type' => [
                'required',
                Rule::in(['fixed', 'variable']),
            ],
            'is_taxable' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        SalaryComponent::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'type' => $validated['type'],
            'calculation_type' => $validated['calculation_type'],
            'is_taxable' => $request->boolean('is_taxable'),
            'is_active' => true,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('administrator.salary-components.index')
            ->with('success', 'Komponen gaji berhasil ditambahkan.');
    }

    public function update(Request $request, SalaryComponent $salaryComponent)
    {
        $this->authorizeAdministrator();

        $request->merge([
            'code' => strtoupper(trim($request->code ?? '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash:ascii',
                Rule::unique('salary_components', 'code')->ignore($salaryComponent->id),
            ],
            'type' => ['required', Rule::in(['earning', 'deduction'])],
            'calculation_type' => [
                'required',
                Rule::in(['fixed', 'variable']),
            ],
            'is_taxable' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $salaryComponent->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'type' => $validated['type'],
            'calculation_type' => $validated['calculation_type'],
            'is_taxable' => $request->boolean('is_taxable'),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('administrator.salary-components.index')
            ->with('success', 'Komponen gaji berhasil diperbarui.');
    }

    public function toggleStatus(SalaryComponent $salaryComponent)
    {
        $this->authorizeAdministrator();

        $salaryComponent->update([
            'is_active' => !$salaryComponent->is_active,
        ]);

        return redirect()
            ->route('administrator.salary-components.index')
            ->with(
                'success',
                $salaryComponent->is_active
                    ? 'Komponen gaji berhasil diaktifkan.'
                    : 'Komponen gaji berhasil dinonaktifkan.'
            );
    }
}
