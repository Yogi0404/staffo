<?php


use Illuminate\Support\Facades\Schedule;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Administrator Controllers
use App\Http\Controllers\Administrator\DashboardController as AdministratorDashboardController;
use App\Http\Controllers\Administrator\UserManagementController;
use App\Http\Controllers\Administrator\RoleManagementController;
use App\Http\Controllers\Administrator\AccountSettingsController;
use App\Http\Controllers\Administrator\NotificationController;
use App\Http\Controllers\Administrator\ApprovalController;
use App\Http\Controllers\Administrator\EmployeeManagementController;
use App\Http\Controllers\Administrator\WorkScheduleController;
use App\Http\Controllers\Administrator\AttendanceManagementController;
use App\Http\Controllers\Administrator\ManualAttendanceController;
use App\Http\Controllers\Administrator\AttendanceReportController;
use App\Http\Controllers\Administrator\OfficeLocationController;
use App\Http\Controllers\Administrator\SalaryComponentManagementController;
use App\Http\Controllers\Administrator\EmployeeSalarySettingController;
use App\Http\Controllers\Administrator\PayrollManagementController;
use App\Http\Controllers\Employee\ProfileController as EmployeeProfileController;
use App\Http\Controllers\HR\ApprovalController as HRApprovalController;

// Shared Notification Controller
use App\Http\Controllers\NotificationController as UserNotificationController;

// HR Controllers
use App\Http\Controllers\HR\DashboardController as HRDashboardController;

// Employee Controllers
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\AttendanceController as EmployeeAttendanceController;
use App\Http\Controllers\Employee\LeaveController as EmployeeLeaveController;
use App\Http\Controllers\Employee\OvertimeController as EmployeeOvertimeController;
use App\Http\Controllers\Employee\PayslipController as EmployeePayslipController;

// ======================================================
// NEXHRIS - AUTOMATIC ABSENT GENERATION
// ======================================================

Schedule::command('attendance:generate-absent')
    ->dailyAt('17:01')
    ->weekdays()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::get('/login', [AuthController::class, 'showLogin']);

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Redirect berdasarkan role
    Route::get('/dashboard', [AuthController::class, 'redirectDashboard'])
        ->name('dashboard.redirect');

    /*
    |--------------------------------------------------------------------------
    | User Notifications
    |--------------------------------------------------------------------------
    */

    Route::prefix('notifications')
        ->name('notifications.')
        ->controller(UserNotificationController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::patch('/{notification}/read', 'markAsRead')
                ->whereNumber('notification')
                ->name('read');
        });


    /*
    |--------------------------------------------------------------------------
    | Administrator Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('administrator')
        ->name('administrator.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [
                AdministratorDashboardController::class,
                'index'
            ])->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | User Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('users')
                ->name('users.')
                ->controller(UserManagementController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');

                    Route::get('/{user}/edit', 'edit')
                        ->whereNumber('user')
                        ->name('edit');

                    Route::put('/{user}', 'update')
                        ->whereNumber('user')
                        ->name('update');

                    Route::patch('/{user}/status', 'updateStatus')
                        ->whereNumber('user')
                        ->name('status');
                });


            /*
            |--------------------------------------------------------------------------
            | Role Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('roles')
                ->name('roles.')
                ->controller(RoleManagementController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{role}/edit', 'edit')
                        ->whereNumber('role')
                        ->name('edit');

                    Route::put('/{role}', 'update')
                        ->whereNumber('role')
                        ->name('update');
                });
            /*
            |--------------------------------------------------------------------------
            | Account Settings
            |--------------------------------------------------------------------------
            */

            Route::prefix('settings')
                ->name('settings.')
                ->controller(AccountSettingsController::class)
                ->group(function () {

                    Route::get('/account', 'index')->name('account');

                    Route::put('/account/profile', 'updateProfile')
                        ->name('account.profile');

                    Route::put('/account/password', 'updatePassword')
                        ->name('account.password');
                });


            /*
            |--------------------------------------------------------------------------
            | Notification Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('notifications')
                ->name('notifications.')
                ->controller(NotificationController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');

                    Route::delete('/{notification}', 'destroy')
                        ->whereNumber('notification')
                        ->name('destroy');
                });


            /*
            |--------------------------------------------------------------------------
            | Approval Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('approvals')
                ->name('approvals.')
                ->controller(ApprovalController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    // Approval Cuti
                    Route::get('/leave/{leaveRequest}', 'showLeave')
                        ->whereNumber('leaveRequest')
                        ->name('leave.show');

                    Route::patch('/leave/{leaveRequest}/decision', 'decideLeave')
                        ->whereNumber('leaveRequest')
                        ->name('leave.decision');

                    // Approval Lembur
                    Route::get('/overtime/{overtimeRequest}', 'showOvertime')
                        ->whereNumber('overtimeRequest')
                        ->name('overtime.show');

                    Route::patch('/overtime/{overtimeRequest}/decision', 'decideOvertime')
                        ->whereNumber('overtimeRequest')
                        ->name('overtime.decision');

                    // Approval Payroll
                    Route::get('/payroll/{payrollPeriod}', 'showPayroll')
                        ->whereNumber('payrollPeriod')
                        ->name('payroll.show');

                    Route::patch('/payroll/{payrollPeriod}/decision', 'decidePayroll')
                        ->whereNumber('payrollPeriod')
                        ->name('payroll.decision');
                });


            /*
            |--------------------------------------------------------------------------
            | Salary Component Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('salary-components')
                ->name('salary-components.')
                ->controller(SalaryComponentManagementController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::post('/', 'store')->name('store');

                    Route::put('/{salaryComponent}', 'update')
                        ->whereNumber('salaryComponent')
                        ->name('update');

                    Route::patch('/{salaryComponent}/status', 'toggleStatus')
                        ->whereNumber('salaryComponent')
                        ->name('status');
                });


            /*
            |--------------------------------------------------------------------------
            | Employee Salary Settings
            |--------------------------------------------------------------------------
            */

            Route::prefix('salary-settings')
                ->name('salary-settings.')
                ->controller(EmployeeSalarySettingController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{employee}', 'show')
                        ->whereNumber('employee')
                        ->name('show');

                    Route::post('/{employee}', 'store')
                        ->whereNumber('employee')
                        ->name('store');

                    Route::patch('/{employee}/{salarySetting}/end', 'end')
                        ->whereNumber('employee')
                        ->whereNumber('salarySetting')
                        ->name('end');
                });


            /*
            |--------------------------------------------------------------------------
            | Payroll Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('payrolls')
                ->name('payrolls.')
                ->controller(PayrollManagementController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::post('/', 'store')->name('store');

                    // Export CSV Transfer
                    Route::get('/{payrollPeriod}/export', 'exportCsv')
                        ->whereNumber('payrollPeriod')
                        ->name('export');

                    // Tandai payroll sudah dibayar
                    Route::patch('/{payrollPeriod}/paid', 'markPaid')
                        ->whereNumber('payrollPeriod')
                        ->name('paid');

                    // Detail payroll
                    Route::get('/{payrollPeriod}', 'show')
                        ->whereNumber('payrollPeriod')
                        ->name('show');

                    // Generate payroll
                    Route::post('/{payrollPeriod}/generate', 'generate')
                        ->whereNumber('payrollPeriod')
                        ->name('generate');
                });


            /*
            |--------------------------------------------------------------------------
            | Employee Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('employees')
                ->name('employees.')
                ->controller(EmployeeManagementController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');

                    // Archived Employees
                    Route::get('/archived', 'archived')->name('archived');

                    Route::patch('/{id}/restore', 'restore')
                        ->whereNumber('id')
                        ->name('restore');

                    Route::get('/{employee}', 'show')->name('show');

                    Route::get('/{employee}/edit', 'edit')->name('edit');

                    Route::put('/{employee}', 'update')->name('update');

                    Route::patch('/{employee}/deactivate', 'deactivate')
                        ->name('deactivate');

                    Route::delete('/{employee}', 'destroy')
                        ->name('destroy');
                    Route::get('/export/pdf', 'exportPdf')->name('export-pdf');
                });


            /*
            |--------------------------------------------------------------------------
            | Work Schedule Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('work-schedules')
                ->name('work-schedules.')
                ->controller(WorkScheduleController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::put('/', 'update')->name('update');
                });


            /*
            |--------------------------------------------------------------------------
            | Attendance Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('attendances')
                ->name('attendances.')
                ->controller(AttendanceManagementController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');
                });


            /*
            |--------------------------------------------------------------------------
            | Attendance Reports
            |--------------------------------------------------------------------------
            */

            Route::prefix('attendance-reports')
                ->name('attendance-reports.')
                ->controller(AttendanceReportController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/export', 'exportCsv')
                        ->name('export');

                    // Export PDF
                    Route::get('/export/pdf', 'exportPdf')
                        ->name('pdf');
                });


            /*
            |--------------------------------------------------------------------------
            | Manual Attendance
            |--------------------------------------------------------------------------
            */

            Route::prefix('manual-attendances')
                ->name('manual-attendances.')
                ->controller(ManualAttendanceController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')->name('create');

                    Route::post('/', 'store')->name('store');
                });


            /*
            |--------------------------------------------------------------------------
            | Office Location Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('office-locations')
                ->name('office-locations.')
                ->controller(OfficeLocationController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::put('/', 'update')->name('update');
                });
        });


    /*
    |--------------------------------------------------------------------------
    | HR Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('hr')
        ->name('hr.')
        ->group(function () {

            Route::get('/dashboard', [
                HRDashboardController::class,
                'index'
            ])->name('dashboard');

            // Employee Management - HR
            Route::prefix('employees')
                ->name('employees.')
                ->controller(\App\Http\Controllers\HR\EmployeeController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');

                    Route::get('/archived', 'archived')->name('archived');
                    Route::post('/{id}/restore', 'restore')->name('restore');

                    Route::get('/{employee}/edit', 'edit')
                        ->whereNumber('employee')
                        ->name('edit');

                    Route::put('/{employee}', 'update')
                        ->whereNumber('employee')
                        ->name('update');

                    Route::post('/{employee}/deactivate', 'deactivate')
                        ->whereNumber('employee')
                        ->name('deactivate');

                    Route::delete('/{employee}', 'destroy')
                        ->whereNumber('employee')
                        ->name('destroy');

                    Route::get('/{employee}', 'show')
                        ->whereNumber('employee')
                        ->name('show');
                });


            // Approval Management - HR
            Route::prefix('approvals')
                ->name('approvals.')
                ->controller(HRApprovalController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    // Approval Cuti
                    Route::get('/leave/{leaveRequest}', 'showLeave')
                        ->whereNumber('leaveRequest')
                        ->name('leave.show');

                    Route::patch('/leave/{leaveRequest}/decision', 'decideLeave')
                        ->whereNumber('leaveRequest')
                        ->name('leave.decision');

                    // Approval Lembur
                    Route::get('/overtime/{overtimeRequest}', 'showOvertime')
                        ->whereNumber('overtimeRequest')
                        ->name('overtime.show');

                    Route::patch('/overtime/{overtimeRequest}/decision', 'decideOvertime')
                        ->whereNumber('overtimeRequest')
                        ->name('overtime.decision');

                    // Approval Payroll
                    Route::get('/payroll/{payrollPeriod}', 'showPayroll')
                        ->whereNumber('payrollPeriod')
                        ->name('payroll.show');

                    Route::patch('/payroll/{payrollPeriod}/decision', 'decidePayroll')
                        ->whereNumber('payrollPeriod')
                        ->name('payroll.decision');
                });

        });


    /*
    |--------------------------------------------------------------------------
    | Employee Routes
    |--------------------------------------------------------------------------
    */

    Route::prefix('employee')
        ->name('employee.')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', [
                EmployeeDashboardController::class,
                'index'
            ])->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Employee Payslips
            |--------------------------------------------------------------------------
            */

            Route::prefix('payslips')
                ->name('payslips.')
                ->controller(EmployeePayslipController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{payroll}/download', 'download')
                        ->whereNumber('payroll')
                        ->name('download');

                    Route::get('/{payroll}', 'show')
                        ->whereNumber('payroll')
                        ->name('show');
                });


            /*
            |--------------------------------------------------------------------------
            | Employee Attendance
            |--------------------------------------------------------------------------
            */

            Route::prefix('attendances')
                ->name('attendances.')
                ->controller(EmployeeAttendanceController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/history', 'history')->name('history');

                    Route::get('/history-export', 'exportHistory')
                        ->name('history-export');

                    Route::get('/history-export/pdf', 'exportHistoryPdf')
                        ->name('history-export-pdf');

                    Route::get('/history/{attendance}', 'historyDetail')
                        ->whereNumber('attendance')
                        ->name('history-detail');

                    Route::post('/check-in', 'checkIn')->name('check-in');

                    Route::post('/check-out', 'checkOut')->name('check-out');
                });


            /*
            |--------------------------------------------------------------------------
            | Employee Leave Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('leaves')
                ->name('leaves.')
                ->controller(EmployeeLeaveController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')->name('create');

                    Route::post('/', 'store')->name('store');

                    Route::patch('/{leaveRequest}/cancel', 'cancel')
                        ->whereNumber('leaveRequest')
                        ->name('cancel');
                });


            /*
            |--------------------------------------------------------------------------
            | Employee Overtime Management
            |--------------------------------------------------------------------------
            */

            Route::prefix('overtimes')
                ->name('overtimes.')
                ->controller(EmployeeOvertimeController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')->name('create');

                    Route::post('/', 'store')->name('store');

                    Route::patch('/{overtimeRequest}/cancel', 'cancel')
                        ->whereNumber('overtimeRequest')
                        ->name('cancel');
                });

            /*
|--------------------------------------------------------------------------
| Employee Profile
|--------------------------------------------------------------------------
*/

            Route::prefix('profile')
                ->name('profile.')
                ->controller(EmployeeProfileController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::patch('/', 'update')->name('update');

                    Route::patch('/password', 'updatePassword')
                        ->name('password');
                });
        });
});
