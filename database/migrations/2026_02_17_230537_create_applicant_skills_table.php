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
    Schema::create('applicant_skills', function (Blueprint $table) {
        $table->id();

        // كل مهارة مرتبطة بمتقدم واحد
        $table->foreignId('applicant_id')
              ->constrained('applicants')
              ->cascadeOnDelete();

        $table->string('skill');          // اسم المهارة
        $table->integer('level')->nullable(); // مستوى المهارة (اختياري)

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_skills');
    }
};
