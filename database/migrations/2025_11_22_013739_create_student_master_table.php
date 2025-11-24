<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_master', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('name')->nullable(); // opsional
            $table->string('student_class')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_master');
    }
};