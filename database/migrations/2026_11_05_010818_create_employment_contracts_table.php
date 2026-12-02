<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employment_contracts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->string('contract_number')->unique();

            $table->enum('contract_type', [
                'permanent',
                'fixed_term',
                'internship'
            ]);

            $table->date('start_date');
            $table->date('end_date')->nullable();

            $table->decimal('salary', 15, 2);
            $table->enum('status', [
                'active',
                'expired',
                'terminated'
            ])->default('active');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employment_contracts');
    }
};