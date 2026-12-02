<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();

            // Informasi notifikasi
            $table->string('title', 150);
            $table->text('message');

            // Jenis notifikasi
            $table->enum('type', [
                'info',
                'success',
                'warning',
                'danger'
            ])->default('info');

            // Target penerima
            $table->enum('target_type', [
                'all',
                'role',
                'user'
            ])->default('all');

            $table->foreignId('target_role_id')
                ->nullable()
                ->constrained('roles')
                ->nullOnDelete();

            $table->foreignId('target_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Pembuat notifikasi
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Waktu kedaluwarsa notifikasi
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->index(['target_type', 'target_role_id']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_notifications');
    }
};
