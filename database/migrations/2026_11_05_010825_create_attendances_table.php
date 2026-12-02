<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('employee_schedule_id')
                ->nullable()
                ->constrained('employee_schedules')
                ->nullOnDelete();

            $table->date('attendance_date');

            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();

            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();

            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();

            $table->string('check_in_photo')->nullable();
            $table->string('check_out_photo')->nullable();

            $table->unsignedSmallInteger('work_duration')->nullable();

            $table->enum('status', [
                'present',
                'late',
                'absent',
                'incomplete'
            ])->default('present');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['employee_id', 'attendance_date'],
                'employee_attendance_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};