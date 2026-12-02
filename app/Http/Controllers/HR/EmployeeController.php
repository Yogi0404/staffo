<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeHistory;
use App\Models\Position;
use App\Services\LeaveBalanceAllocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class EmployeeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    | HR dan Manager boleh melihat data employee.
    | Hanya HR yang boleh melakukan pengelolaan data.
    */

    private function authorizeHR(): void
    {
        abort_unless(
            auth()->check()
            && in_array(
                auth()->user()->role?->slug,
                ['hr', 'manager']
            ),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    private function authorizeHRManagement(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->role?->slug === 'hr',
            403,
            'Hanya HR yang dapat mengelola data karyawan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Account
    |--------------------------------------------------------------------------
    */

    private function getAvailableEmployeeUsers(?int $employeeId = null)
    {
        return DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->leftJoin('employees', 'employees.user_id', '=', 'users.id')
            ->where('roles.slug', 'employee')
            ->where(function ($query) use ($employeeId) {
                $query->whereNull('employees.id');

                if ($employeeId) {
                    $query->orWhere('employees.id', $employeeId);
                }
            })
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.is_active'
            )
            ->orderBy('users.name')
            ->get();
    }

    private function validateEmployeeUser(
        ?int $userId,
        ?int $employeeId = null
    ): void {
        if (!$userId) {
            return;
        }

        $available = DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->leftJoin('employees', 'employees.user_id', '=', 'users.id')
            ->where('users.id', $userId)
            ->where('roles.slug', 'employee')
            ->where(function ($query) use ($employeeId) {
                $query->whereNull('employees.id');

                if ($employeeId) {
                    $query->orWhere('employees.id', $employeeId);
                }
            })
            ->exists();

        if (!$available) {
            throw ValidationException::withMessages([
                'user_id' => 'Akun tidak valid, bukan akun Employee, atau sudah terhubung dengan karyawan lain.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Code
    |--------------------------------------------------------------------------
    */

    private function generateEmployeeCode(): string
    {
        $year = now()->format('Y');
        $prefix = "EMP-{$year}-";

        $lastCode = Employee::withTrashed()
            ->where('employee_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('employee_code')
            ->value('employee_code');

        $lastNumber = $lastCode
            ? (int) substr($lastCode, strlen($prefix))
            : 0;

        return $prefix . str_pad(
            $lastNumber + 1,
            4,
            '0',
            STR_PAD_LEFT
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizeHR();

        // Nilai jumlah data per halaman: 10, 15, 20, 50, atau all.
        $perPage = (string) $request->input('per_page', '10');

        if (!in_array($perPage, ['10', '15', '20', '50', 'all'], true)) {
            $perPage = '10';
        }

        // Query utama daftar karyawan + pencarian dan filter.
        $employeeQuery = Employee::with([
                'department',
                'position',
                'user',
            ])
            ->when($request->input('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->input('department'), function ($query, $department) {
                $query->where('department_id', $department);
            })
            ->when($request->input('status'), function ($query, $status) {
                $query->where('employment_status', $status);
            })
            ->when($request->input('employment_type'), function ($query, $type) {
                $query->where('employment_type', $type);
            })
            ->latest();

        // Untuk pilihan "Semua Data", tetap gunakan paginator agar Blade
        // dapat memakai total(), firstItem(), lastItem(), hasPages(), dll.
        if ($perPage === 'all') {
            $totalFilteredEmployees = (clone $employeeQuery)->count();
            $paginationSize = max($totalFilteredEmployees, 1);
        } else {
            $paginationSize = (int) $perPage;
        }

        $employees = $employeeQuery
            ->paginate($paginationSize)
            ->withQueryString();

        // Data filter dropdown.
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $positions = Position::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Statistik keseluruhan (tidak terpengaruh filter pencarian).
        $totalEmployees = Employee::count();

        $activeEmployees = Employee::where(
            'employment_status',
            'active'
        )->count();

        $inactiveEmployees = Employee::where(
            'employment_status',
            'inactive'
        )->count();

        $resignedEmployees = Employee::where(
            'employment_status',
            'resigned'
        )->count();

        $terminatedEmployees = Employee::where(
            'employment_status',
            'terminated'
        )->count();

        // Variabel filter agar tersedia langsung di Blade.
        $search = $request->input('search', '');
        $department = $request->input('department', '');
        $status = $request->input('status', '');

        return view('hr.employees.index', compact(
            'employees',
            'departments',
            'positions',
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'resignedEmployees',
            'terminatedEmployees',
            'perPage',
            'search',
            'department',
            'status'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->authorizeHRManagement();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $positions = Position::where('is_active', true)
            ->orderBy('name')
            ->get();

        $supervisors = Employee::where('employment_status', 'active')
            ->orderBy('full_name')
            ->get();

        $availableUsers = $this->getAvailableEmployeeUsers();

        return view('hr.employees.create', compact(
            'departments',
            'positions',
            'supervisors',
            'availableUsers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        LeaveBalanceAllocator $leaveBalanceAllocator
    ) {
        $this->authorizeHRManagement();

        $validated = $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
                Rule::unique('employees', 'user_id'),
            ],

            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:employees,email',
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:2000'],

            'department_id' => [
                'required',
                'exists:departments,id',
            ],
            'position_id' => [
                'required',
                'exists:positions,id',
            ],
            'supervisor_id' => [
                'nullable',
                'exists:employees,id',
            ],

            'hire_date' => ['required', 'date'],
            'employment_type' => [
                'required',
                Rule::in(['permanent', 'contract', 'internship']),
            ],
            'employment_status' => [
                'required',
                Rule::in(['active', 'inactive', 'resigned', 'terminated']),
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $this->validateEmployeeUser(
            isset($validated['user_id'])
                ? (int) $validated['user_id']
                : null
        );

        $position = Position::where('id', $validated['position_id'])
            ->where('department_id', $validated['department_id'])
            ->where('is_active', true)
            ->first();

        if (!$position) {
            return back()
                ->withInput()
                ->withErrors([
                    'position_id' => 'Posisi tidak sesuai dengan departemen yang dipilih.',
                ]);
        }

        if (!empty($validated['supervisor_id'])) {
            $supervisorExists = Employee::where(
                'id',
                $validated['supervisor_id']
            )
                ->where('employment_status', 'active')
                ->exists();

            if (!$supervisorExists) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'supervisor_id' => 'Supervisor yang dipilih tidak valid.',
                    ]);
            }
        }

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store(
                'employees',
                'public'
            );
        }

        try {
            DB::transaction(function () use (
                $validated,
                $photoPath,
                $leaveBalanceAllocator
            ) {
                $employee = Employee::create([
                    'user_id' => $validated['user_id'] ?? null,
                    'employee_code' => $this->generateEmployeeCode(),
                    'full_name' => $validated['full_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'gender' => $validated['gender'] ?? null,
                    'birth_date' => $validated['birth_date'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'department_id' => $validated['department_id'],
                    'position_id' => $validated['position_id'],
                    'supervisor_id' => $validated['supervisor_id'] ?? null,
                    'hire_date' => $validated['hire_date'],
                    'employment_type' => $validated['employment_type'],
                    'employment_status' => $validated['employment_status'],
                    'photo' => $photoPath,
                ]);

                $leaveBalanceAllocator->allocateForEmployee($employee);

                EmployeeHistory::create([
                    'employee_id' => $employee->id,
                    'previous_department_id' => null,
                    'new_department_id' => $employee->department_id,
                    'previous_position_id' => null,
                    'new_position_id' => $employee->position_id,
                    'changed_by' => auth()->id(),
                    'change_type' => 'initial',
                    'effective_date' => $employee->hire_date,
                    'notes' => 'Data karyawan pertama kali ditambahkan.',
                ]);
            });
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('hr.employees.index')
            ->with(
                'success',
                'Data karyawan berhasil ditambahkan dan akun login berhasil dihubungkan jika dipilih.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(Employee $employee)
    {
        $this->authorizeHR();

        $employee->load([
            'department',
            'position',
            'user',
        ]);

        $supervisor = $employee->supervisor_id
            ? Employee::find($employee->supervisor_id)
            : null;

        $histories = DB::table('employee_histories')
            ->leftJoin(
                'departments as previous_departments',
                'employee_histories.previous_department_id',
                '=',
                'previous_departments.id'
            )
            ->leftJoin(
                'departments as new_departments',
                'employee_histories.new_department_id',
                '=',
                'new_departments.id'
            )
            ->leftJoin(
                'positions as previous_positions',
                'employee_histories.previous_position_id',
                '=',
                'previous_positions.id'
            )
            ->leftJoin(
                'positions as new_positions',
                'employee_histories.new_position_id',
                '=',
                'new_positions.id'
            )
            ->leftJoin(
                'users as users',
                'employee_histories.changed_by',
                '=',
                'users.id'
            )
            ->where('employee_histories.employee_id', $employee->id)
            ->select(
                'employee_histories.*',
                'previous_departments.name as previous_department',
                'new_departments.name as new_department',
                'previous_positions.name as previous_position',
                'new_positions.name as new_position',
                'users.name as changed_by_name'
            )
            ->orderByDesc('employee_histories.effective_date')
            ->get();

        $contracts = DB::table('employment_contracts')
            ->where('employee_id', $employee->id)
            ->orderByDesc('start_date')
            ->get();

        return view('hr.employees.show', compact(
            'employee',
            'supervisor',
            'histories',
            'contracts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Employee $employee)
    {
        $this->authorizeHRManagement();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $positions = Position::where(function ($query) use ($employee) {
            $query->where('is_active', true)
                ->orWhere('id', $employee->position_id);
        })
            ->orderBy('name')
            ->get();

        $supervisors = Employee::where('employment_status', 'active')
            ->where('id', '!=', $employee->id)
            ->orderBy('full_name')
            ->get();

        $availableUsers = $this->getAvailableEmployeeUsers($employee->id);

        return view('hr.employees.edit', compact(
            'employee',
            'departments',
            'positions',
            'supervisors',
            'availableUsers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Employee $employee,
        LeaveBalanceAllocator $leaveBalanceAllocator
    ) {
        $this->authorizeHRManagement();

        $validated = $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
                Rule::unique('employees', 'user_id')->ignore($employee->id),
            ],

            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('employees', 'email')->ignore($employee->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:2000'],

            'department_id' => [
                'required',
                'exists:departments,id',
            ],
            'position_id' => [
                'required',
                'exists:positions,id',
            ],
            'supervisor_id' => [
                'nullable',
                'exists:employees,id',
                Rule::notIn([$employee->id]),
            ],

            'hire_date' => ['required', 'date'],
            'employment_type' => [
                'required',
                Rule::in(['permanent', 'contract', 'internship']),
            ],
            'employment_status' => [
                'required',
                Rule::in(['active', 'inactive', 'resigned', 'terminated']),
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $this->validateEmployeeUser(
            isset($validated['user_id'])
                ? (int) $validated['user_id']
                : null,
            $employee->id
        );

        $position = Position::where('id', $validated['position_id'])
            ->where('department_id', $validated['department_id'])
            ->where(function ($query) use ($employee) {
                $query->where('is_active', true)
                    ->orWhere('id', $employee->position_id);
            })
            ->first();

        if (!$position) {
            return back()
                ->withInput()
                ->withErrors([
                    'position_id' => 'Posisi tidak sesuai dengan departemen atau sudah tidak aktif.',
                ]);
        }

        if (!empty($validated['supervisor_id'])) {
            $supervisorExists = Employee::where(
                'id',
                $validated['supervisor_id']
            )
                ->where('employment_status', 'active')
                ->exists();

            if (!$supervisorExists) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'supervisor_id' => 'Supervisor yang dipilih tidak valid.',
                    ]);
            }
        }

        $oldPhoto = $employee->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store(
                'employees',
                'public'
            );
        }

        try {
            DB::transaction(function () use (
                $employee,
                $validated,
                $newPhoto,
                $leaveBalanceAllocator
            ) {
                $employee = Employee::whereKey($employee->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $previousDepartmentId = $employee->department_id;
                $previousPositionId = $employee->position_id;
                $previousStatus = $employee->employment_status;
                $previousUserId = $employee->user_id;

                $newUserId = $validated['user_id'] ?? null;

                $departmentChanged =
                    (int) $previousDepartmentId !==
                    (int) $validated['department_id'];

                $positionChanged =
                    (int) $previousPositionId !==
                    (int) $validated['position_id'];

                $statusChanged =
                    $previousStatus !== $validated['employment_status'];

                $employee->update([
                    'user_id' => $newUserId,
                    'full_name' => $validated['full_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'gender' => $validated['gender'] ?? null,
                    'birth_date' => $validated['birth_date'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'department_id' => $validated['department_id'],
                    'position_id' => $validated['position_id'],
                    'supervisor_id' => $validated['supervisor_id'] ?? null,
                    'hire_date' => $validated['hire_date'],
                    'employment_type' => $validated['employment_type'],
                    'employment_status' => $validated['employment_status'],
                    'photo' => $newPhoto ?? $employee->photo,
                ]);

                $leaveBalanceAllocator->allocateForEmployee($employee);

                if ($previousUserId && $previousUserId != $newUserId) {
                    DB::table('users')
                        ->where('id', $previousUserId)
                        ->update(['is_active' => false]);
                }

                if ($statusChanged && $newUserId) {
                    DB::table('users')
                        ->where('id', $newUserId)
                        ->update([
                            'is_active' => $validated['employment_status'] === 'active',
                        ]);
                }

                if ($departmentChanged || $positionChanged) {
                    EmployeeHistory::create([
                        'employee_id' => $employee->id,
                        'previous_department_id' => $previousDepartmentId,
                        'new_department_id' => $employee->department_id,
                        'previous_position_id' => $previousPositionId,
                        'new_position_id' => $employee->position_id,
                        'changed_by' => auth()->id(),
                        'change_type' => $departmentChanged
                            ? 'transfer'
                            : 'promotion',
                        'effective_date' => now()->toDateString(),
                        'notes' => $departmentChanged
                            ? 'Perubahan departemen dan/atau jabatan.'
                            : 'Perubahan jabatan.',
                    ]);
                }

                if ($statusChanged) {
                    EmployeeHistory::create([
                        'employee_id' => $employee->id,
                        'previous_department_id' => $previousDepartmentId,
                        'new_department_id' => $employee->department_id,
                        'previous_position_id' => $previousPositionId,
                        'new_position_id' => $employee->position_id,
                        'changed_by' => auth()->id(),
                        'change_type' => 'status_change',
                        'effective_date' => now()->toDateString(),
                        'notes' => "Perubahan status kerja dari {$previousStatus} menjadi {$validated['employment_status']}.",
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('hr.employees.show', $employee->id)
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | DEACTIVATE
    |--------------------------------------------------------------------------
    */

    public function deactivate(Employee $employee)
    {
        $this->authorizeHRManagement();

        if ($employee->employment_status !== 'active') {
            return back()->with(
                'error',
                'Karyawan ini tidak berstatus aktif.'
            );
        }

        DB::transaction(function () use ($employee) {
            $employee = Employee::whereKey($employee->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousStatus = $employee->employment_status;

            $employee->update([
                'employment_status' => 'inactive',
            ]);

            EmployeeHistory::create([
                'employee_id' => $employee->id,
                'previous_department_id' => $employee->department_id,
                'new_department_id' => $employee->department_id,
                'previous_position_id' => $employee->position_id,
                'new_position_id' => $employee->position_id,
                'changed_by' => auth()->id(),
                'change_type' => 'status_change',
                'effective_date' => now()->toDateString(),
                'notes' => "Karyawan dinonaktifkan. Status sebelumnya: {$previousStatus}.",
            ]);

            if ($employee->user_id) {
                DB::table('users')
                    ->where('id', $employee->user_id)
                    ->update(['is_active' => false]);
            }
        });

        return redirect()
            ->route('hr.employees.index')
            ->with('success', 'Karyawan berhasil dinonaktifkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | ARCHIVE
    |--------------------------------------------------------------------------
    */

    public function destroy(Employee $employee)
    {
        $this->authorizeHRManagement();

        if ($employee->employment_status === 'active') {
            return back()->with(
                'error',
                'Nonaktifkan karyawan terlebih dahulu sebelum mengarsipkannya.'
            );
        }

        DB::transaction(function () use ($employee) {
            $employee = Employee::whereKey($employee->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($employee->user_id) {
                DB::table('users')
                    ->where('id', $employee->user_id)
                    ->update(['is_active' => false]);
            }

            $employee->delete();
        });

        return redirect()
            ->route('hr.employees.index')
            ->with('success', 'Data karyawan berhasil diarsipkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | ARCHIVED EMPLOYEES
    |--------------------------------------------------------------------------
    */

    public function archived(Request $request)
    {
        $this->authorizeHRManagement();

        $search = $request->input('search');

        $employees = Employee::onlyTrashed()
            ->with(['department', 'position'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('hr.employees.archived', compact(
            'employees',
            'search'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | RESTORE
    |--------------------------------------------------------------------------
    */

    public function restore($id)
    {
        $this->authorizeHRManagement();

        $employee = Employee::onlyTrashed()->findOrFail($id);

        $employee->restore();

        return redirect()
            ->route('hr.employees.archived')
            ->with('success', 'Data karyawan berhasil dipulihkan.');
    }
}
