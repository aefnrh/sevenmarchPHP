<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_number')->unique(); // RSV-20240101-001
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained('pets')->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('doctors')->nullOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->enum('status', [
                'menunggu_konfirmasi',
                'dikonfirmasi',
                'dijadwalkan',
                'sedang_diperiksa',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_konfirmasi');
            $table->enum('source', ['website', 'admin']);
            $table->text('complaint')->nullable(); // Keluhan
            $table->boolean('whatsapp_sent')->default(false);
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};