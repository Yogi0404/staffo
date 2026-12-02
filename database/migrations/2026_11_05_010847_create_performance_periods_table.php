<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_periods', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');

            $table->enum('status', [
                'draft',
                'active',
                'completed'
            ])->default('draft');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                ['start_date', 'end_date'],
                'performance_period_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_periods');
    }
};