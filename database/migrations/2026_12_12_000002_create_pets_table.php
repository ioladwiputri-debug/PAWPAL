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
            $table->foreignId('shelter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('breed')->nullable();
            $table->unsignedInteger('age_months');
            $table->enum('gender', ['male', 'female']);
            $table->enum('status', ['tersedia', 'diproses', 'teradopsi'])->default('tersedia');
            $table->boolean('steril')->default(false);
            $table->string('emoji')->nullable();
            $table->text('description')->nullable();
            $table->date('entered_at')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
