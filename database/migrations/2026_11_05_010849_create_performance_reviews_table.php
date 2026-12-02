<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('performance_period_id')
                ->constrained('performance_periods')
                ->restrictOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('kpi_indicator_id')
                ->constrained('kpi_indicators')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('score', 5, 2);
            $table->decimal('weighted_score', 7, 2)->default(0);

            $table->text('comments')->nullable();

            $table->enum('status', [
                'draft',
                'submitted',
                'approved'
            ])->default('draft');

            $table->timestamps();

            $table->unique(
                ['performance_period_id', 'employee_id', 'kpi_indicator_id'],
                'performance_review_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};