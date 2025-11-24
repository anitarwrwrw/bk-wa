<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('consultation_queues', function (Blueprint $table) {
        $table->id();
        $table->string('student_name');
        $table->string('student_class');
        $table->string('student_phone');
        $table->string('category'); // akademik, bullying, dll
        $table->enum('status', ['waiting', 'ongoing', 'finished'])->default('waiting');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_queues');
    }
};
