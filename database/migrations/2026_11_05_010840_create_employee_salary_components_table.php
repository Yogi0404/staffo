<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_salary_components', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('salary_component_id')
                ->constrained('salary_components')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);

            $table->date('effective_date');
            $table->date('end_date')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(
                ['employee_id', 'salary_component_id'],
                'employee_salary_component_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_salary_components');
    }
};