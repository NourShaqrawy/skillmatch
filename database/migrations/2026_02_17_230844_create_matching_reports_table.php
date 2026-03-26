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
    Schema::create('matching_reports', function (Blueprint $table) {
        $table->id();

        // التقرير مرتبط بطلب تقديم واحد
        $table->foreignId('application_id')
              ->constrained('applications')
              ->cascadeOnDelete();

        // نتيجة الـ Matching
        $table->integer('score')->nullable(); // 0–100

        // تقرير نصي كامل
        $table->longText('report_text')->nullable();

        // تقرير JSON من Gemini
        $table->json('report_json')->nullable();

        // نوع التقرير (optional)
        $table->string('type')->default('ai'); // ai | manual | hybrid

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matching_reports');
    }
};
