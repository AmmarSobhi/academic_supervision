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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('university_id')->unique();
            $table->string('major');
            $table->enum('academic_plan', ['بكالوريوس', 'ماجستير', 'دكتوراه'])->default('بكالوريوس');
            $table->enum('status', ['نشط', 'تحت الإشراف', 'متوقف'])->default('نشط');
            $table->foreignId('supervisor_id')
                ->nullable()
                ->constrained('supervisors')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
