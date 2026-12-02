<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('work_shift_id')
                ->nullable()
                ->constrained('work_shifts')
                ->nullOnDelete();

            $table->date('schedule_date');

            $table->enum('day_type', [
                'workday',
                'day_off',
                'holiday'
            ])->default('workday');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['employee_id', 'schedule_date'],
                'employee_schedule_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_schedules');
    }
};