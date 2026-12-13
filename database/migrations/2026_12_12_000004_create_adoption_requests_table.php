<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->string('applicant_name');
            $table->string('phone');
            $table->string('address');
            $table->text('reason');
            $table->enum('status', [
                'diajukan',
                'diverifikasi',
                'disetujui',
                'meet_greet',
                'selesai',
                'ditolak',
            ])->default('diajukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
    }
};
