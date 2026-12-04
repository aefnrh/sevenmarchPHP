<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('pet_number')->unique(); // PET-0001
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('name'); // Nama hewan
            $table->enum('species', ['anjing', 'kucing', 'burung', 'lainnya']);
            $table->string('breed')->nullable(); // Ras
            $table->enum('gender', ['jantan', 'betina']);
            $table->date('birth_date')->nullable();
            $table->string('estimated_age')->nullable(); // Perkiraan usia
            $table->decimal('last_weight', 5, 2)->nullable(); // kg
            $table->string('color_marks')->nullable(); // Warna/ciri khusus
            $table->date('registered_at');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};