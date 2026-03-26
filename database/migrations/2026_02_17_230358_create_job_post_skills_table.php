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
    Schema::create('job_post_skills', function (Blueprint $table) {
        $table->id();

        // كل مهارة مرتبطة بوظيفة واحدة
        $table->foreignId('job_post_id')
              ->constrained('ats_jobs')
              ->cascadeOnDelete();

        $table->string('skill');          // اسم المهارة المطلوبة
        $table->integer('importance')->default(3); // مستوى الأهمية (1-5)

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_post_skills');
    }
};
