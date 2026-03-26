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
    Schema::create('cvs', function (Blueprint $table) {
        $table->id();

        // CV قد يكون مرفوعًا من HR أو Applicant
        $table->foreignId('user_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->foreignId('applicant_id')
              ->nullable()
              ->constrained('applicants')
              ->nullOnDelete();

        // معلومات الملف
        $table->string('file_path');
        $table->string('disk')->default('public');
        $table->string('mime_type')->nullable();
        $table->integer('size')->nullable();
        $table->string('original_name')->nullable();

        // النص المستخرج
        $table->longText('extracted_text')->nullable();
        $table->longText('cleaned_text')->nullable();

        // نتيجة التحليل من Gemini
        $table->json('analysis_json')->nullable();
        $table->integer('score')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};
