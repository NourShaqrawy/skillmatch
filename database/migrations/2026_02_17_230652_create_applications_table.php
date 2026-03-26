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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();

        // المتقدم
        $table->foreignId('applicant_id')
              ->constrained('applicants')
              ->cascadeOnDelete();

        // الوظيفة
        $table->foreignId('job_post_id')
              ->constrained('ats_jobs')
              ->cascadeOnDelete();

        // CV المستخدم في التقديم
        $table->foreignId('cv_id')
              ->nullable()
              ->constrained('cvs')
              ->nullOnDelete();

        // نتيجة الـ Matching
        $table->integer('match_score')->nullable(); // 0–100
        $table->json('match_details')->nullable();  // تفاصيل التحليل من Gemini

        // حالة الطلب الحالية (Applied, Screening, Interview…)
        $table->string('current_stage')->default('Applied');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
