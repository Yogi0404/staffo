<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('department_id')
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('position_id')
                ->constrained('positions')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description');
            $table->text('requirements')->nullable();

            $table->unsignedSmallInteger('available_positions')->default(1);

            $table->date('published_at')->nullable();
            $table->date('closing_date')->nullable();

            $table->enum('employment_type', [
                'permanent',
                'contract',
                'internship'
            ])->default('permanent');

            $table->enum('status', [
                'draft',
                'published',
                'closed',
                'cancelled'
            ])->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};