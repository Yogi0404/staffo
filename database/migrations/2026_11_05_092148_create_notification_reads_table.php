
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_reads', function (Blueprint $table) {
            $table->id();

            // Relasi ke notifikasi
            $table->foreignId('system_notification_id')
                ->constrained('system_notifications')
                ->cascadeOnDelete();

            // Relasi ke pengguna
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Waktu notifikasi dibaca
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Satu pengguna hanya memiliki satu catatan baca per notifikasi
            $table->unique(
                ['system_notification_id', 'user_id'],
                'notification_reads_unique'
            );

            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_reads');
    }
};
