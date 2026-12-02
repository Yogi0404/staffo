<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Models\WorkShift;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollManagementController extends Controller
{
    /**
     * Memastikan hanya administrator yang dapat mengakses.
     */
    private function authorizeAdministrator(): void
    {
        abort_unless(
            auth()->user()?->hasRole('administrator'),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    /**
     * Daftar periode payroll.
     */
    public function index()
    {
        $this->authorizeAdministrator();

        $payrollPeriods = PayrollPeriod::query()
            ->withCount('payrolls')
            ->withSum('payrolls', 'net_salary')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view(
            'administrator.payrolls.index',
            compact('payrollPeriods')
        );
    }

    /**
     * Membuat periode payroll baru.
     */
    public function store(Request $request)
    {
        $this->authorizeAdministrator();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'start_date' => [
                'required',
                'date',
            ],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],
            'payment_date' => [
                'nullable',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ], [
            'name.required' => 'Nama periode payroll wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal akhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
        ]);

        $overlap = PayrollPeriod::query()
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_date' => 'Periode payroll bertabrakan dengan periode yang sudah ada.',
            ]);
        }

        PayrollPeriod::create([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'payment_date' => $validated['payment_date'] ?? null,
            'status' => 'draft',
            'created_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('administrator.payrolls.index')
            ->with('success', 'Periode payroll berhasil dibuat.');
    }

    /**
     * Menampilkan detail periode dan hasil payroll.
     */
    public function show(PayrollPeriod $payrollPeriod)
    {
        $this->authorizeAdministrator();

        $payrollPeriod->load([
            'creator',
            'approver',
            'payrolls.employee.department',
            'payrolls.employee.position',
            'payrolls.details',
        ]);

        $payrollPeriod->loadCount('payrolls');

        $totalBasicSalary = $payrollPeriod->payrolls->sum('basic_salary');
        $totalEarnings = $payrollPeriod->payrolls->sum('total_earnings');
        $totalDeductions = $payrollPeriod->payrolls->sum('total_deductions');
        $totalGrossSalary = $payrollPeriod->payrolls->sum('gross_salary');
        $totalNetSalary = $payrollPeriod->payrolls->sum('net_salary');

        $calculatedCount = $payrollPeriod->payrolls
            ->where('status', 'calculated')
            ->count();

        $approvedCount = $payrollPeriod->payrolls
            ->where('status', 'approved')
            ->count();

        $paidCount = $payrollPeriod->payrolls
            ->where('status', 'paid')
            ->count();

        return view('administrator.payrolls.show', compact(
            'payrollPeriod',
            'totalBasicSalary',
            'totalEarnings',
            'totalDeductions',
            'totalGrossSalary',
            'totalNetSalary',
            'calculatedCount',
            'approvedCount',
            'paidCount'
        ));
    }

    /**
     * Menghitung dasar upah lembur.
     *
     * Catatan:
     * calculation_type = fixed digunakan sebagai asumsi
     * komponen tunjangan tetap.
     *
     * Pastikan klasifikasi komponen gaji perusahaan
     * memang menggunakan pengertian tersebut.
     */
    private function calculateOvertimeWageBasis($components): float
    {
        $earningComponents = $components->filter(function ($item) {
            return $item->salaryComponent
                && $item->salaryComponent->type === 'earning';
        });

        $totalWage = (float) $earningComponents->sum('amount');

        $fixedWage = (float) $earningComponents
            ->filter(function ($item) {
                $component = $item->salaryComponent;

                return $component->code === 'BASIC'
                    || $component->calculation_type === 'fixed';
            })
            ->sum('amount');

        if ($totalWage <= 0) {
            return 0;
        }

        return max($fixedWage, $totalWage * 0.75);
    }

    /**
     * Menghitung durasi lembur yang benar-benar berada
     * di luar jam kerja reguler.
     *
     * Senin-Jumat:
     * Lembur hanya dihitung setelah jam pulang reguler.
     *
     * Sabtu-Minggu:
     * Seluruh durasi pengajuan dihitung.
     */
    private function getEligibleOvertimeMinutes(
        OvertimeRequest $overtime,
        WorkShift $workShift
    ): int {
        $date = Carbon::parse(
            $overtime->overtime_date
        )->toDateString();

        $start = Carbon::parse(
            $date . ' ' . $overtime->start_time
        );

        $end = Carbon::parse(
            $date . ' ' . $overtime->end_time
        );

        if ($end->lessThanOrEqualTo($start)) {
            return 0;
        }

        $overtimeDate = Carbon::parse($date);

        // Sabtu dan Minggu adalah hari libur perusahaan.
        if ($overtimeDate->isWeekend()) {
            return (int) $start->diffInMinutes($end);
        }

        // Hari kerja: gunakan jam pulang reguler.
        $regularEnd = Carbon::parse(
            $date . ' ' . $workShift->end_time
        );

        // Pengajuan yang selesai sebelum jam pulang
        // tidak menghasilkan durasi lembur.
        if ($end->lessThanOrEqualTo($regularEnd)) {
            return 0;
        }

        // Jika pengajuan dimulai sebelum jam pulang,
        // hitung hanya bagian setelah jam pulang.
        $eligibleStart = $start->greaterThan($regularEnd)
            ? $start
            : $regularEnd;

        return (int) $eligibleStart->diffInMinutes($end);
    }

    /**
     * Menghitung nominal lembur.
     *
     * Hari kerja:
     * - Jam pertama: 1,5 kali.
     * - Jam berikutnya: 2 kali.
     *
     * Hari libur pola lima hari kerja:
     * - Jam 1-8: 2 kali.
     * - Jam 9: 3 kali.
     * - Jam 10-12: 4 kali.
     */
    private function calculateOvertimeAmount(
        float $monthlyWage,
        int $totalMinutes,
        bool $isHoliday
    ): float {
        if ($monthlyWage <= 0 || $totalMinutes <= 0) {
            return 0;
        }

        $hourlyWage = $monthlyWage / 173;

        if (!$isHoliday) {
            $firstHourMinutes = min($totalMinutes, 60);

            $remainingMinutes = max(
                0,
                $totalMinutes - 60
            );

            $multiplier = (
                ($firstHourMinutes / 60) * 1.5
            ) + (
                ($remainingMinutes / 60) * 2
            );

            return round($multiplier * $hourlyWage, 2);
        }

        $firstEightHours = min($totalMinutes, 480);

        $ninthHour = min(
            max(0, $totalMinutes - 480),
            60
        );

        $remainingHours = min(
            max(0, $totalMinutes - 540),
            180
        );

        $multiplier = (
            ($firstEightHours / 60) * 2
        ) + (
            ($ninthHour / 60) * 3
        ) + (
            ($remainingHours / 60) * 4
        );

        return round($multiplier * $hourlyWage, 2);
    }

    /**
     * Generate payroll seluruh karyawan aktif.
     *
     * Integrasi:
     * - Komponen gaji reguler.
     * - Pengajuan lembur yang disetujui.
     * - Perhitungan nominal lembur.
     * - Snapshot detail payroll.
     */
    public function generate(PayrollPeriod $payrollPeriod)
    {
        $this->authorizeAdministrator();

        DB::transaction(function () use ($payrollPeriod) {

            /*
             * Kunci periode untuk mencegah generate bersamaan.
             */
            $lockedPeriod = PayrollPeriod::query()
                ->whereKey($payrollPeriod->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPeriod->status !== 'draft') {
                throw ValidationException::withMessages([
                    'payroll' => 'Payroll hanya dapat dibuat ketika periode masih berstatus draft.',
                ]);
            }

            if ($lockedPeriod->payrolls()->exists()) {
                throw ValidationException::withMessages([
                    'payroll' => 'Payroll untuk periode ini sudah pernah dibuat.',
                ]);
            }

            /*
             * Ambil konfigurasi jam kerja reguler.
             */
            $workShift = WorkShift::query()
                ->where('code', 'REGULER')
                ->where('is_active', true)
                ->first();

            if (!$workShift) {
                throw ValidationException::withMessages([
                    'payroll' => 'Konfigurasi jam kerja reguler belum tersedia atau tidak aktif.',
                ]);
            }

            /*
             * Ambil karyawan aktif beserta komponen gajinya.
             */
            $employees = Employee::query()
                ->where('employment_status', 'active')
                ->with([
                    'salaryComponents' => function ($query) use ($lockedPeriod) {
                        $query
                            ->where('is_active', true)
                            ->whereDate(
                                'effective_date',
                                '<=',
                                $lockedPeriod->end_date
                            )
                            ->where(function ($q) use ($lockedPeriod) {
                                $q->whereNull('end_date')
                                    ->orWhereDate(
                                        'end_date',
                                        '>=',
                                        $lockedPeriod->end_date
                                    );
                            })
                            ->with('salaryComponent');
                    },
                ])
                ->orderBy('full_name')
                ->get();

            if ($employees->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll' => 'Tidak ada karyawan aktif yang dapat diproses.',
                ]);
            }

            /*
             * Validasi komponen gaji.
             */
            $employeesWithoutSalary = $employees->filter(
                function ($employee) {
                    return $employee->salaryComponents
                        ->filter(
                            fn ($item) => $item->salaryComponent !== null
                        )
                        ->isEmpty();
                }
            );

            if ($employeesWithoutSalary->isNotEmpty()) {
                $names = $employeesWithoutSalary
                    ->pluck('full_name')
                    ->implode(', ');

                throw ValidationException::withMessages([
                    'payroll' => 'Karyawan berikut belum memiliki komponen gaji yang berlaku: ' . $names,
                ]);
            }

            /*
             * Ambil pengajuan lembur yang:
             * - Sudah disetujui.
             * - Masuk dalam periode payroll.
             * - Sudah selesai dilaksanakan.
             */
            $today = now()->toDateString();
            $currentTime = now()->format('H:i:s');

            $overtimeRequests = OvertimeRequest::query()
                ->whereIn('employee_id', $employees->pluck('id'))
                ->where('status', 'approved')
                ->whereDate(
                    'overtime_date',
                    '>=',
                    $lockedPeriod->start_date
                )
                ->whereDate(
                    'overtime_date',
                    '<=',
                    $lockedPeriod->end_date
                )
                ->where(function ($query) use ($today, $currentTime) {
                    $query
                        ->whereDate('overtime_date', '<', $today)
                        ->orWhere(function ($q) use ($today, $currentTime) {
                            $q->whereDate('overtime_date', $today)
                                ->where('end_time', '<=', $currentTime);
                        });
                })
                ->orderBy('overtime_date')
                ->orderBy('start_time')
                ->lockForUpdate()
                ->get();

            /*
             * Kelompokkan pengajuan lembur berdasarkan karyawan.
             */
            $overtimeByEmployee = $overtimeRequests
                ->groupBy('employee_id');

            /*
             * Proses payroll masing-masing karyawan.
             */
            foreach ($employees as $employee) {

                $components = $employee->salaryComponents
                    ->filter(
                        fn ($item) => $item->salaryComponent !== null
                    );

                /*
                 * Gaji pokok.
                 */
                $basicSalary = (float) $components
                    ->filter(function ($item) {
                        return $item->salaryComponent->code === 'BASIC';
                    })
                    ->sum('amount');

                /*
                 * Pendapatan reguler.
                 */
                $regularEarnings = (float) $components
                    ->filter(function ($item) {
                        return $item->salaryComponent->type === 'earning'
                            && $item->salaryComponent->code !== 'BASIC';
                    })
                    ->sum('amount');

                /*
                 * Potongan reguler.
                 */
                $totalDeductions = (float) $components
                    ->filter(function ($item) {
                        return $item->salaryComponent->type === 'deduction';
                    })
                    ->sum('amount');

                /*
                 * Dasar upah lembur.
                 */
                $overtimeWageBasis = $this->calculateOvertimeWageBasis(
                    $components
                );

                /*
                 * Lembur karyawan.
                 */
                $employeeOvertimes = $overtimeByEmployee->get(
                    $employee->id,
                    collect()
                );

                $overtimeByDate = $employeeOvertimes->groupBy(
                    fn ($item) => Carbon::parse(
                        $item->overtime_date
                    )->toDateString()
                );

                $totalOvertimeEarnings = 0;
                $overtimeDetails = [];

                /*
                 * Hitung lembur per tanggal.
                 */
                foreach ($overtimeByDate as $date => $dailyOvertimes) {

                    $overtimeDate = Carbon::parse($date);

                    $isHoliday = $overtimeDate->isWeekend();

                    $dailyMinutes = 0;
                    $dailyDescriptions = [];

                    foreach ($dailyOvertimes as $overtime) {

                        $eligibleMinutes = $this->getEligibleOvertimeMinutes(
                            $overtime,
                            $workShift
                        );

                        if ($eligibleMinutes <= 0) {
                            continue;
                        }

                        $dailyMinutes += $eligibleMinutes;

                        $hours = intdiv($eligibleMinutes, 60);
                        $minutes = $eligibleMinutes % 60;

                        $dailyDescriptions[] = sprintf(
                            '%s-%s, dihitung %s jam %s menit. Alasan: %s',
                            substr($overtime->start_time, 0, 5),
                            substr($overtime->end_time, 0, 5),
                            $hours,
                            $minutes,
                            $overtime->reason
                        );
                    }

                    if ($dailyMinutes <= 0) {
                        continue;
                    }

                    /*
                     * Batas lembur harian.
                     */
                    $maximumMinutes = $isHoliday ? 720 : 240;

                    if ($dailyMinutes > $maximumMinutes) {
                        throw ValidationException::withMessages([
                            'payroll' => sprintf(
                                'Durasi lembur %s pada tanggal %s melebihi batas harian. Periksa pengajuan lembur.',
                                $employee->full_name,
                                $overtimeDate->format('d-m-Y')
                            ),
                        ]);
                    }

                    /*
                     * Hitung nominal lembur harian.
                     */
                    $overtimeAmount = $this->calculateOvertimeAmount(
                        $overtimeWageBasis,
                        $dailyMinutes,
                        $isHoliday
                    );

                    $totalOvertimeEarnings += $overtimeAmount;

                    /*
                     * Simpan rincian lembur.
                     */
                    $overtimeDetails[] = [
                        'component_name' => 'Upah Lembur - ' .
                            $overtimeDate->format('d-m-Y'),

                        'type' => 'earning',

                        'amount' => $overtimeAmount,

                        'description' => sprintf(
                            'Lembur %s. Total %s menit. Dasar upah lembur Rp%s. %s',
                            $isHoliday ? 'hari libur' : 'hari kerja',
                            $dailyMinutes,
                            number_format(
                                $overtimeWageBasis,
                                2,
                                ',',
                                '.'
                            ),
                            implode(' | ', $dailyDescriptions)
                        ),
                    ];
                }

                /*
                 * Total pendapatan dan gaji.
                 */
                $totalEarnings = $regularEarnings
                    + $totalOvertimeEarnings;

                $grossSalary = $basicSalary + $totalEarnings;

                $netSalary = $grossSalary - $totalDeductions;

                /*
                 * Simpan payroll utama.
                 */
                $payroll = Payroll::create([
                    'payroll_period_id' => $lockedPeriod->id,
                    'employee_id' => $employee->id,

                    'basic_salary' => $basicSalary,
                    'total_earnings' => $totalEarnings,
                    'total_deductions' => $totalDeductions,

                    'gross_salary' => $grossSalary,
                    'net_salary' => $netSalary,

                    'status' => 'calculated',

                    'processed_by' => auth()->id(),
                    'processed_at' => now(),

                    'notes' => 'Payroll dihitung otomatis oleh sistem, termasuk lembur yang telah disetujui.',
                ]);

                /*
                 * Simpan komponen gaji reguler.
                 */
                foreach ($components as $item) {

                    $component = $item->salaryComponent;

                    $payroll->details()->create([
                        'salary_component_id' => $component->id,
                        'component_name' => $component->name,
                        'type' => $component->type,
                        'amount' => $item->amount,
                        'description' => $component->description,
                    ]);
                }

                /*
                 * Simpan rincian lembur.
                 * Tidak menggunakan salary_component_id
                 * karena lembur berasal dari transaksi.
                 */
                foreach ($overtimeDetails as $detail) {

                    $payroll->details()->create([
                        'salary_component_id' => null,
                        'component_name' => $detail['component_name'],
                        'type' => $detail['type'],
                        'amount' => $detail['amount'],
                        'description' => $detail['description'],
                    ]);
                }
            }

            /*
             * Ubah status periode.
             */
            $lockedPeriod->update([
                'status' => 'processing',
            ]);
        });

        return redirect()
            ->route('administrator.payrolls.show', $payrollPeriod->id)
            ->with(
                'success',
                'Payroll berhasil dihitung, termasuk pendapatan lembur yang telah disetujui.'
            );
    }

    /**
     * Export daftar transfer payroll dalam CSV simulasi.
     *
     * Nomor rekening pada file ini adalah data dummy.
     * Bukan template resmi upload myBCA Bisnis/KlikBCA Bisnis.
     */
    public function exportCsv(PayrollPeriod $payrollPeriod)
    {
        $this->authorizeAdministrator();

        if ($payrollPeriod->status !== 'approved') {
            throw ValidationException::withMessages([
                'payroll' => 'Export hanya dapat dilakukan pada payroll yang sudah disetujui.',
            ]);
        }

        $payrolls = Payroll::with([
                'employee.department',
                'employee.position',
                'details',
            ])
            ->where('payroll_period_id', $payrollPeriod->id)
            ->where('status', 'approved')
            ->orderBy('id')
            ->get();

        if ($payrolls->isEmpty()) {
            throw ValidationException::withMessages([
                'payroll' => 'Tidak ada data payroll berstatus approved untuk diexport.',
            ]);
        }

        if ($payrolls->contains(fn ($payroll) => !$payroll->employee)) {
            throw ValidationException::withMessages([
                'payroll' => 'Ada data karyawan yang tidak ditemukan. Periksa payroll terlebih dahulu.',
            ]);
        }

        $filename = 'REKAP_PAYROLL_' .
            $payrollPeriod->start_date->format('Ym') .
            '.csv';

        return response()->streamDownload(function () use (
            $payrolls,
            $payrollPeriod
        ) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 dan delimiter titik koma agar kolom terpisah di Excel Indonesia.
            fwrite($handle, "\xEF\xBB\xBF");

            $delimiter = ';';
            $enclosure = '"';
            $escape = '\\';

            fputcsv($handle, [
                'NO',
                'ID PAYROLL',
                'KODE KARYAWAN',
                'NAMA KARYAWAN',
                'DEPARTEMEN',
                'JABATAN',
                'NAMA PERIODE',
                'TANGGAL MULAI PERIODE',
                'TANGGAL AKHIR PERIODE',
                'TANGGAL PEMBAYARAN',
                'BANK TUJUAN',
                'KODE BANK',
                'NOMOR REKENING (DUMMY)',
                'GAJI POKOK',
                'PENDAPATAN REGULER',
                'UPAH LEMBUR',
                'TOTAL PENDAPATAN',
                'TOTAL POTONGAN',
                'GAJI KOTOR',
                'GAJI BERSIH / NOMINAL TRANSFER',
                'STATUS PAYROLL',
                'BERITA TRANSFER',
            ], $delimiter, $enclosure, $escape);

            foreach ($payrolls as $index => $payroll) {
                $employee = $payroll->employee;

                // Lembur disimpan sebagai detail earning dengan nama "Upah Lembur - ...".
                $overtimeAmount = (float) $payroll->details
                    ->filter(function ($detail) {
                        return $detail->type === 'earning'
                            && str_starts_with(
                                strtolower((string) $detail->component_name),
                                'upah lembur'
                            );
                    })
                    ->sum('amount');

                $regularEarnings = max(
                    0,
                    (float) $payroll->total_earnings - $overtimeAmount
                );

                // Nomor rekening tetap dummy; bukan data rekening bank karyawan.
                $dummyAccount = '888' . str_pad(
                    (string) $employee->id,
                    7,
                    '0',
                    STR_PAD_LEFT
                );

                fputcsv($handle, [
                    $index + 1,
                    $payroll->id,
                    $employee->employee_code ?? '',
                    $employee->full_name,
                    $employee->department?->name ?? '',
                    $employee->position?->name ?? '',
                    $payrollPeriod->name,
                    $payrollPeriod->start_date->format('Y-m-d'),
                    $payrollPeriod->end_date->format('Y-m-d'),
                    $payrollPeriod->payment_date
                        ? $payrollPeriod->payment_date->format('Y-m-d')
                        : '',
                    'BCA (SIMULASI)',
                    '014',
                    $dummyAccount,
                    (int) round((float) $payroll->basic_salary),
                    (int) round($regularEarnings),
                    (int) round($overtimeAmount),
                    (int) round((float) $payroll->total_earnings),
                    (int) round((float) $payroll->total_deductions),
                    (int) round((float) $payroll->gross_salary),
                    (int) round((float) $payroll->net_salary),
                    strtoupper((string) $payroll->status),
                    'GAJI ' . strtoupper($payrollPeriod->name),
                ], $delimiter, $enclosure, $escape);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Menandai seluruh payroll dalam periode sebagai sudah dibayar.
     * Dilakukan setelah transfer benar-benar selesai di luar sistem.
     */
    public function markPaid(PayrollPeriod $payrollPeriod)
    {
        $this->authorizeAdministrator();

        DB::transaction(function () use ($payrollPeriod) {

            $lockedPeriod = PayrollPeriod::whereKey($payrollPeriod->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPeriod->status !== 'approved') {
                throw ValidationException::withMessages([
                    'payroll' => 'Hanya payroll berstatus approved yang dapat ditandai sudah dibayar.',
                ]);
            }

            $payrollQuery = Payroll::where(
                'payroll_period_id',
                $lockedPeriod->id
            );

            $totalPayroll = (clone $payrollQuery)->count();

            $approvedPayroll = (clone $payrollQuery)
                ->where('status', 'approved')
                ->count();

            if (
                $totalPayroll === 0 ||
                $approvedPayroll !== $totalPayroll
            ) {
                throw ValidationException::withMessages([
                    'payroll' => 'Semua data payroll harus berstatus approved sebelum ditandai dibayar.',
                ]);
            }

            $payrollQuery->update([
                'status' => 'paid',
            ]);

            $lockedPeriod->update([
                'status' => 'paid',
            ]);
        });

        return redirect()
            ->route('administrator.payrolls.show', $payrollPeriod->id)
            ->with('success', 'Payroll berhasil ditandai sudah dibayar.');
    }
}