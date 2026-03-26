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
    Schema::create('cv_experience_rewrite', function (Blueprint $table) {
        $table->id();

        // كل خبرة مرتبطة بـ CV واحد
        $table->foreignId('cv_id')
              ->constrained('cvs')
              ->cascadeOnDelete();

        $table->longText('original_text');   // الخبرة الأصلية
        $table->longText('rewritten_text');  // الخبرة المُعاد صياغتها بواسطة Gemini

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_experience_rewrite');
    }
};
