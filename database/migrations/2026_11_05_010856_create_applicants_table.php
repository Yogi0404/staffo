<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_vacancy_id')
                ->constrained('job_vacancies')
                ->restrictOnDelete();

            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 20);

            $table->text('address')->nullable();

            $table->string('cv_file')->nullable();

            $table->enum('status', [
                'applied',
                'screening',
                'interview',
                'accepted',
                'rejected'
            ])->default('applied');

            $table->date('applied_at');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['job_vacancy_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};